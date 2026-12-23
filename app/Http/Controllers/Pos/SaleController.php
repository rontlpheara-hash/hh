<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\StoreSetting;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    private const MAX_TOTAL_CENTS = 999999999999;

    public function create(): View
    {
        return view('pos.create', [
            'products' => Product::where('quantity', '>', 0)->orderBy('name')->get(),
            'customers' => Customer::orderBy('name')->get(),
            'exchangeRate' => StoreSetting::where('key', 'usd_khr_rate')->value('value'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $rate = (int) StoreSetting::where('key', 'usd_khr_rate')->value('value');
        if ($rate < 1) {
            throw ValidationException::withMessages(['exchange_rate' => 'សូមឱ្យ Admin កំណត់អត្រា USD/KHR ជាមុន។']);
        }

        $data = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'paid_usd' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99', 'regex:/^\\d+(\\.\\d{1,2})?$/'],
            'paid_khr' => ['nullable', 'integer', 'min:0', 'max:999999999999'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
        ]);

        $sale = DB::transaction(function () use ($data, $request, $rate): Sale {
            $ids = collect($data['items'])->pluck('product_id')->sort()->values();
            $products = Product::query()->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $totalCents = 0;
            $lines = [];

            foreach ($data['items'] as $index => $item) {
                /** @var Product|null $product */
                $product = $products->get($item['product_id']);
                $quantity = (int) $item['quantity'];

                if (! $product || $product->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" => 'ស្តុកមិនគ្រប់សម្រាប់ទំនិញដែលបានជ្រើស។',
                    ]);
                }

                $unitCents = Money::toCents($product->selling_price_usd);
                if ($unitCents < 1) {
                    throw ValidationException::withMessages([
                        "items.{$index}.product_id" => 'សូមកំណត់តម្លៃលក់ជាដុល្លារឱ្យទំនិញនេះជាមុន។',
                    ]);
                }

                $lineCents = $unitCents * $quantity;
                if ($lineCents > self::MAX_TOTAL_CENTS - $totalCents) {
                    throw ValidationException::withMessages(['items' => 'តម្លៃសរុបធំពេក។']);
                }

                $totalCents += $lineCents;
                $lines[] = compact('product', 'quantity', 'unitCents', 'lineCents');
            }

            $paidUsd = Money::toCents($data['paid_usd'] ?? '0');
            $paidKhr = (int) ($data['paid_khr'] ?? 0);
            if ($paidUsd === 0 && $paidKhr === 0) {
                throw ValidationException::withMessages(['paid_usd' => 'បញ្ចូលចំនួនទឹកប្រាក់ទទួល យ៉ាងហោចណាស់មួយ។']);
            }

            $paidEquivalentCents = $paidUsd + Money::divideRounded($paidKhr * 100, $rate);
            if ($paidEquivalentCents < $totalCents) {
                throw ValidationException::withMessages(['paid_usd' => 'ប្រាក់ទទួលមិនទាន់គ្រប់ចំនួនសរុប។']);
            }

            $invoice = 'INV-'.now()->format('Ymd-His').'-'.Str::upper(Str::random(5));
            $sale = Sale::create([
                'invoice_number' => $invoice,
                'cashier_id' => $request->user()->id,
                'customer_id' => $data['customer_id'] ?? null,
                'sold_at' => now(),
                'total_usd' => Money::fromCents($totalCents),
                'exchange_rate_khr_per_usd' => $rate,
                'paid_usd' => Money::fromCents($paidUsd),
                'paid_khr' => $paidKhr,
                'change_usd' => Money::fromCents($paidEquivalentCents - $totalCents),
            ]);

            foreach ($lines as $line) {
                /** @var Product $product */
                $product = $line['product'];
                $newQuantity = $product->quantity - $line['quantity'];
                $product->update(['quantity' => $newQuantity]);
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $line['quantity'],
                    'unit_price_usd' => Money::fromCents($line['unitCents']),
                    'line_total_usd' => Money::fromCents($line['lineCents']),
                ]);
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'sale_id' => $sale->id,
                    'movement_type' => 'sale',
                    'quantity_delta' => -$line['quantity'],
                    'stock_after' => $newQuantity,
                    'reason' => 'លក់ '.$invoice,
                ]);
            }

            return $sale;
        });

        return redirect()->route('pos.sales.show', $sale)->with('success', 'លក់បានជោគជ័យ។');
    }

    public function show(Request $request, Sale $sale): View
    {
        abort_unless($request->user()->isAdmin() || $sale->cashier_id === $request->user()->id, 403);

        return view('pos.receipt', [
            'sale' => $sale->load(['customer', 'cashier', 'items.product']),
        ]);
    }

    public function index(): View
    {
        return view('admin.sales.index', [
            'sales' => Sale::with(['customer', 'cashier'])->latest('sold_at')->paginate(20),
        ]);
    }
}
