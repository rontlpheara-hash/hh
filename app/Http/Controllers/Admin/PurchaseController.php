<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    private const MAX_TOTAL_CENTS = 999999999999;

    public function index(): View
    {
        return view('admin.purchases.index', [
            'purchases' => Purchase::with(['supplier', 'creator'])->withCount('items')
                ->latest('purchased_at')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.purchases.create', [
            'suppliers' => Supplier::orderBy('name')->get(),
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'purchased_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'items.*.unit_cost_usd' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'regex:/^\\d+(\\.\\d{1,2})?$/'],
        ]);

        $purchase = DB::transaction(function () use ($data, $request): Purchase {
            $ids = collect($data['items'])->pluck('product_id')->sort()->values();
            $products = Product::query()->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $totalCents = 0;
            $lines = [];

            foreach ($data['items'] as $index => $item) {
                $product = $products->get($item['product_id']);
                if (! $product) {
                    throw ValidationException::withMessages([
                        "items.{$index}.product_id" => 'ទំនិញនេះមិនមានទៀតទេ។',
                    ]);
                }
                $quantity = (int) $item['quantity'];
                $unitCents = Money::toCents($item['unit_cost_usd']);
                $lineCents = $unitCents * $quantity;

                if ($product->quantity + $quantity > 4294967295) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" => 'ចំនួនស្តុកលើសកម្រិតដែលប្រព័ន្ធអាចរក្សាទុកបាន។',
                    ]);
                }

                if ($lineCents > self::MAX_TOTAL_CENTS - $totalCents) {
                    throw ValidationException::withMessages(['items' => 'តម្លៃសរុបធំពេក។']);
                }

                $totalCents += $lineCents;
                $lines[] = compact('product', 'quantity', 'unitCents', 'lineCents', 'index');
            }

            $invoice = 'PUR-'.now()->format('Ymd-His').'-'.Str::upper(Str::random(5));
            $purchase = Purchase::create([
                'invoice_number' => $invoice,
                'supplier_id' => $data['supplier_id'],
                'created_by' => $request->user()->id,
                'purchased_at' => $data['purchased_at'],
                'total_usd' => Money::fromCents($totalCents),
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($lines as $line) {
                /** @var Product $product */
                $product = $line['product'];
                $newQuantity = $product->quantity + $line['quantity'];
                $unitCost = Money::fromCents($line['unitCents']);
                $product->update([
                    'quantity' => $newQuantity,
                    'cost_price_usd' => $unitCost,
                ]);
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'quantity' => $line['quantity'],
                    'unit_cost_usd' => $unitCost,
                    'line_total_usd' => Money::fromCents($line['lineCents']),
                ]);
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'purchase_id' => $purchase->id,
                    'movement_type' => 'purchase',
                    'quantity_delta' => $line['quantity'],
                    'stock_after' => $newQuantity,
                    'reason' => 'ទិញចូល '.$invoice,
                ]);
            }

            return $purchase;
        });

        return redirect()->route('admin.purchases.show', $purchase)->with('success', 'បានកត់ត្រាការទិញចូល និងបន្ថែមស្តុក។');
    }

    public function show(Purchase $purchase): View
    {
        return view('admin.purchases.show', [
            'purchase' => $purchase->load(['supplier', 'creator', 'items.product']),
        ]);
    }
}
