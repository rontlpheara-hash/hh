@extends('layouts.admin')
@section('title', 'របាយការណ៍')
@section('heading', 'របាយការណ៍ហាង')
@section('body') @include('layouts.admin-nav') @endsection
@section('content')
<section class="card">
    <form method="get" class="row" style="align-items:end">
        <div class="field"><label for="from">ចាប់ពីថ្ងៃ</label><input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}"></div>
        <div class="field"><label for="to">ដល់ថ្ងៃ</label><input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}"></div>
        <button class="btn" type="submit">អនុវត្ត</button>
        <a class="btn secondary" href="{{ route('admin.reports.index') }}">ខែ/ថ្ងៃទាំងអស់</a>
    </form>
</section>
<div class="stats stats-four">
    <div class="stat"><span class="muted">ប្រតិបត្តិការលក់</span><strong>{{ number_format($salesCount) }}</strong><span class="muted">សរុប ${{ number_format((float) $salesTotal, 2) }}</span></div>
    <div class="stat"><span class="muted">ការទិញចូល</span><strong>{{ number_format($purchaseCount) }}</strong><span class="muted">សរុប ${{ number_format((float) $purchaseTotal, 2) }}</span></div>
    <div class="stat"><span class="muted">ទំនិញស្តុកទាប</span><strong>{{ number_format($lowStockCount) }}</strong><a href="{{ route('admin.products.index', ['stock' => 'low']) }}">មើលស្តុក</a></div>
</div>
<section class="card">
    <div class="row spread"><h2>ទំនិញលក់ដាច់</h2><div class="actions">
        <a class="btn secondary" href="{{ route('admin.reports.export', ['type' => 'sales'] + $filters) }}">CSV ការលក់</a>
        <a class="btn secondary" href="{{ route('admin.reports.export', ['type' => 'purchases'] + $filters) }}">CSV ការទិញចូល</a>
        <a class="btn secondary" href="{{ route('admin.reports.export', ['type' => 'stock'] + $filters) }}">CSV ចលនាស្តុក</a>
    </div></div>
    <div class="table-wrap"><table>
        <thead><tr><th>ទំនិញ</th><th>SKU</th><th>ចំនួនលក់</th><th>ស្តុកសល់</th></tr></thead>
        <tbody>
        @forelse ($topProducts as $product)
            <tr><td>{{ $product->name }}</td><td>{{ $product->sku }}</td><td>{{ number_format($product->sold_quantity ?? 0) }}</td><td>{{ number_format($product->quantity) }}</td></tr>
        @empty
            <tr><td colspan="4" class="muted">មិនមានទិន្នន័យលក់ទេ។</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
