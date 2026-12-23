<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->input('stock') === 'low', fn ($query) => $query->whereColumn('quantity', '<=', 'reorder_level'))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $initialQuantity = $data['initial_quantity'];
        unset($data['initial_quantity']);

        DB::transaction(function () use ($data, $initialQuantity, $request): void {
            $product = Product::create($data + ['quantity' => $initialQuantity]);

            if ($initialQuantity > 0) {
                $product->stockMovements()->create([
                    'user_id' => $request->user()->id,
                    'movement_type' => 'opening',
                    'quantity_delta' => $initialQuantity,
                    'stock_after' => $initialQuantity,
                    'reason' => 'ស្តុកដំបូង',
                ]);
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'បានបង្កើតទំនិញ។');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validatedData($request, $product));

        return redirect()->route('admin.products.index')->with('success', 'បានកែប្រែទំនិញ។');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->stockMovements()->exists()) {
            return back()->with('error', 'មិនអាចលុបទំនិញដែលមានប្រវត្តិស្តុកបានទេ។');
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'បានលុបទំនិញ។');
    }

    public function adjustStock(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'movement_type' => ['required', Rule::in(['stock_in', 'stock_out'])],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($product, $data, $request): void {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);
            $delta = $data['movement_type'] === 'stock_in' ? $data['quantity'] : -$data['quantity'];
            $newQuantity = $lockedProduct->quantity + $delta;

            if ($newQuantity < 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'ចំនួនដកស្តុកធំជាងស្តុកដែលមាន។',
                ]);
            }

            $lockedProduct->update(['quantity' => $newQuantity]);
            $lockedProduct->stockMovements()->create([
                'user_id' => $request->user()->id,
                'movement_type' => $data['movement_type'],
                'quantity_delta' => $delta,
                'stock_after' => $newQuantity,
                'reason' => $data['reason'],
            ]);
        });

        return redirect()->route('admin.products.index')->with('success', 'បានកែសម្រួលស្តុក។');
    }

    private function validatedData(Request $request, ?Product $product = null): array
    {
        $rules = [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($product)],
            'name' => ['required', 'string', 'max:160'],
            'cost_price_usd' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'regex:/^\\d+(\\.\\d{1,2})?$/'],
            'selling_price_usd' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'regex:/^\\d+(\\.\\d{1,2})?$/'],
            'reorder_level' => ['required', 'integer', 'min:0', 'max:1000000'],
        ];

        if (! $product) {
            $rules['initial_quantity'] = ['required', 'integer', 'min:0', 'max:1000000'];
        }

        return $request->validate($rules);
    }
}
