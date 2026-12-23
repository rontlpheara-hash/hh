<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $sales = $this->salesQuery($filters);
        $purchases = $this->purchasesQuery($filters);

        return view('admin.reports.index', [
            'filters' => $filters,
            'salesCount' => (clone $sales)->count(),
            'salesTotal' => (clone $sales)->sum('total_usd'),
            'purchaseCount' => (clone $purchases)->count(),
            'purchaseTotal' => (clone $purchases)->sum('total_usd'),
            'lowStockCount' => Product::whereColumn('quantity', '<=', 'reorder_level')->count(),
            'topProducts' => Product::withSum(['saleItems as sold_quantity' => function ($query) use ($filters): void {
                $query->whereHas('sale', function ($query) use ($filters): void {
                    $this->applyRange($query, 'sold_at', $filters);
                });
            }], 'quantity')
                ->orderByDesc('sold_quantity')
                ->limit(8)
                ->get(),
        ]);
    }

    public function export(Request $request, string $type): StreamedResponse
    {
        abort_unless(in_array($type, ['sales', 'purchases', 'stock'], true), 404);
        $filters = $this->validatedFilters($request);
        $filename = $type.'-report-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($type, $filters): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                throw new \RuntimeException('Unable to open CSV output stream.');
            }
            fwrite($output, "\xEF\xBB\xBF");

            if ($type === 'sales') {
                fputcsv($output, ['Invoice', 'Date', 'Cashier', 'Customer', 'Total USD', 'USD paid', 'KHR paid', 'Rate KHR/USD', 'Change USD']);
                Sale::with(['cashier', 'customer'])->tap(fn ($query) => $this->applyRange($query, 'sold_at', $filters))
                    ->orderBy('id')->lazyById(500)->each(function (Sale $sale) use ($output): void {
                        fputcsv($output, [
                            $this->safeCell($sale->invoice_number),
                            $sale->sold_at->format('Y-m-d H:i'),
                            $this->safeCell($sale->cashier->name),
                            $this->safeCell($sale->customer?->name ?? ''),
                            $sale->total_usd,
                            $sale->paid_usd,
                            $sale->paid_khr,
                            $sale->exchange_rate_khr_per_usd,
                            $sale->change_usd,
                        ]);
                    });
            } elseif ($type === 'purchases') {
                fputcsv($output, ['Invoice', 'Date', 'Supplier', 'Created by', 'Total USD', 'Notes']);
                Purchase::with(['supplier', 'creator'])->tap(fn ($query) => $this->applyRange($query, 'purchased_at', $filters))
                    ->orderBy('id')->lazyById(500)->each(function (Purchase $purchase) use ($output): void {
                        fputcsv($output, [
                            $this->safeCell($purchase->invoice_number),
                            $purchase->purchased_at->format('Y-m-d'),
                            $this->safeCell($purchase->supplier->name),
                            $this->safeCell($purchase->creator->name),
                            $purchase->total_usd,
                            $this->safeCell($purchase->notes ?? ''),
                        ]);
                    });
            } else {
                fputcsv($output, ['Date', 'SKU', 'Product', 'Type', 'Quantity delta', 'Stock after', 'Reason', 'User']);
                StockMovement::with(['product', 'user'])->tap(fn ($query) => $this->applyRange($query, 'created_at', $filters))
                    ->orderBy('id')->lazyById(500)->each(function (StockMovement $movement) use ($output): void {
                        fputcsv($output, [
                            $movement->created_at->format('Y-m-d H:i'),
                            $this->safeCell($movement->product->sku),
                            $this->safeCell($movement->product->name),
                            $this->safeCell($movement->movement_type),
                            $movement->quantity_delta,
                            $movement->stock_after,
                            $this->safeCell($movement->reason),
                            $this->safeCell($movement->user->name),
                        ]);
                    });
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validatedFilters(Request $request): array
    {
        $filters = Validator::make($request->only(['from', 'to']), [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ])->validate();

        if (! empty($filters['from']) && ! empty($filters['to']) && Carbon::parse($filters['to'])->lt(Carbon::parse($filters['from']))) {
            throw ValidationException::withMessages(['to' => 'កាលបរិច្ឆេទបញ្ចប់ត្រូវតែស្មើ ឬក្រោយកាលបរិច្ឆេទចាប់ផ្តើម។']);
        }

        return $filters;
    }

    private function salesQuery(array $filters): Builder
    {
        return $this->applyRange(Sale::query(), 'sold_at', $filters);
    }

    private function purchasesQuery(array $filters): Builder
    {
        return $this->applyRange(Purchase::query(), 'purchased_at', $filters);
    }

    private function applyRange(Builder $query, string $column, array $filters): Builder
    {
        return $query
            ->when($filters['from'] ?? null, fn (Builder $builder, string $from) => $builder->whereDate($column, '>=', $from))
            ->when($filters['to'] ?? null, fn (Builder $builder, string $to) => $builder->whereDate($column, '<=', $to));
    }

    private function safeCell(string $value): string
    {
        return preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1 ? "'".$value : $value;
    }
}
