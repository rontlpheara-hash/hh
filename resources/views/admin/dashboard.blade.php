@extends('layouts.admin')

@section('title', 'ផ្ទាំងគ្រប់គ្រង')
@section('heading', 'ផ្ទាំងគ្រប់គ្រង')

@section('body')
    @include('layouts.admin-nav')
@endsection

@section('content')
<div class="stats stats-four">
    <div class="stat"><span class="muted">លក់ថ្ងៃនេះ</span><strong>${{ number_format((float) $todaySalesTotal, 2) }}</strong><span class="muted">{{ number_format($todaySalesCount) }} វិក្កយបត្រ</span></div>
    <div class="stat"><span class="muted">ទំនិញសរុប</span><strong>{{ number_format($productCount) }}</strong><a href="{{ route('admin.products.index') }}">គ្រប់គ្រងទំនិញ</a></div>
    <div class="stat"><span class="muted">ស្តុកតាមថ្លៃដើម</span><strong>${{ number_format((float) $inventoryValue, 2) }}</strong><span class="muted">ទិញចូលថ្ងៃនេះ ${{ number_format((float) $todayPurchaseTotal, 2) }}</span></div>
    <div class="stat"><span class="muted">ស្តុកទាប</span><strong>{{ number_format($lowStockCount) }}</strong><a href="{{ route('admin.products.index', ['stock' => 'low']) }}">មើលទំនិញ</a></div>
</div>
<section class="card">
    <div class="row spread" style="margin-bottom:10px">
        <h2>ចាប់ផ្តើមរហ័ស</h2>
        <div class="actions">
            <a class="btn" href="{{ route('pos.create') }}">+ លក់ទំនិញ</a>
            <a class="btn secondary" href="{{ route('admin.purchases.create') }}">+ ទិញចូល</a>
            <a class="btn secondary" href="{{ route('admin.products.create') }}">+ បន្ថែមទំនិញ</a>
        </div>
    </div>
</section>
<section class="card">
    <div class="row spread" style="margin-bottom:10px"><h2>ទំនិញដែលត្រូវបំពេញស្តុក</h2><a href="{{ route('admin.products.index', ['stock' => 'low']) }}">មើលទំនិញទាំងអស់</a></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>SKU</th><th>ឈ្មោះទំនិញ</th><th>ប្រភេទ</th><th>ស្តុក</th><th>កម្រិតជូនដំណឹង</th></tr></thead>
            <tbody>
            @forelse ($lowStockProducts as $product)
                <tr>
                    <td>{{ $product->sku }}</td><td>{{ $product->name }}</td><td>{{ $product->category->name }}</td>
                    <td><span class="badge low">{{ $product->quantity }}</span></td><td>{{ $product->reorder_level }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">មិនមានទំនិញជិតអស់ទេ។</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
<section class="card">
    <div class="row spread" style="margin-bottom:10px"><h2>ការលក់ថ្មីៗ</h2><a href="{{ route('admin.sales.index') }}">ប្រវត្តិលក់</a></div>
    <div class="table-wrap"><table>
        <thead><tr><th>វិក្កយបត្រ</th><th>ម៉ោង</th><th>អតិថិជន</th><th>អ្នកលក់</th><th>សរុប</th><th></th></tr></thead>
        <tbody>
        @forelse ($recentSales as $sale)
            <tr><td>{{ $sale->invoice_number }}</td><td>{{ $sale->sold_at->format('H:i') }}</td><td>{{ $sale->customer?->name ?? 'ទូទៅ' }}</td><td>{{ $sale->cashier->name }}</td><td>${{ number_format((float) $sale->total_usd, 2) }}</td><td><a href="{{ route('pos.sales.show', $sale) }}">វិក្កយបត្រ</a></td></tr>
        @empty
            <tr><td colspan="6" class="muted">មិនទាន់មានការលក់។</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
