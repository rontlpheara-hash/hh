@extends('layouts.admin')
@section('title', 'វិក្កយបត្រទិញចូល')
@section('heading', 'វិក្កយបត្រទិញចូល')
@section('top-action')
    <a class="btn secondary" href="{{ route('admin.purchases.index') }}">ត្រឡប់ទៅបញ្ជី</a>
@endsection
@section('body') @include('layouts.admin-nav') @endsection
@section('content')
<section class="card receipt">
    <div class="row spread"><div><h2>{{ $purchase->invoice_number }}</h2><p class="muted">{{ $purchase->purchased_at->format('Y-m-d') }} · {{ $purchase->supplier->name }}</p></div><div class="badge">កត់ត្រាដោយ {{ $purchase->creator->name }}</div></div>
    <div class="table-wrap"><table>
        <thead><tr><th>SKU</th><th>ទំនិញ</th><th>ចំនួន</th><th>ថ្លៃ/ឯកតា (USD)</th><th>សរុប (USD)</th></tr></thead>
        <tbody>@foreach ($purchase->items as $item)
            <tr><td>{{ $item->product->sku }}</td><td>{{ $item->product->name }}</td><td>{{ number_format($item->quantity) }}</td><td>${{ number_format((float) $item->unit_cost_usd, 2) }}</td><td>${{ number_format((float) $item->line_total_usd, 2) }}</td></tr>
        @endforeach</tbody>
        <tfoot><tr><th colspan="4" style="text-align:right">សរុប</th><th>${{ number_format((float) $purchase->total_usd, 2) }}</th></tr></tfoot>
    </table></div>
    @if ($purchase->notes)<p>ចំណាំ៖ {{ $purchase->notes }}</p>@endif
</section>
@endsection
