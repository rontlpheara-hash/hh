@extends('layouts.admin')
@php($totalKhr = \App\Support\Money::divideRounded(\App\Support\Money::toCents($sale->total_usd) * $sale->exchange_rate_khr_per_usd, 100))
@section('title', 'វិក្កយបត្រ')
@section('heading', 'វិក្កយបត្រលក់')
@section('top-action')
    <div class="actions"><button class="btn" type="button" onclick="window.print()">បោះពុម្ព</button><a class="btn secondary" href="{{ route('pos.create') }}">លក់បន្ត</a></div>
@endsection
@section('body') @include('layouts.pos-nav') @endsection
@section('content')
<section class="card receipt" id="receipt">
    <div class="receipt-head">
        <div><div class="brand-mark">ហាង</div><div class="muted">វិក្កយបត្រលក់</div></div>
        <div class="receipt-meta"><strong>{{ $sale->invoice_number }}</strong><br>{{ $sale->sold_at->format('Y-m-d H:i') }}<br>អ្នកលក់៖ {{ $sale->cashier->name }}</div>
    </div>
    @if ($sale->customer)<p>អតិថិជន៖ <strong>{{ $sale->customer->name }}</strong> {{ $sale->customer->phone }}</p>@endif
    <div class="table-wrap"><table>
        <thead><tr><th>SKU</th><th>ទំនិញ</th><th>ចំនួន</th><th>តម្លៃ/ឯកតា</th><th>សរុប</th></tr></thead>
        <tbody>
        @foreach ($sale->items as $item)
            <tr><td>{{ $item->product->sku }}</td><td>{{ $item->product->name }}</td><td>{{ number_format($item->quantity) }}</td><td>${{ number_format((float) $item->unit_price_usd, 2) }}</td><td>${{ number_format((float) $item->line_total_usd, 2) }}</td></tr>
        @endforeach
        </tbody>
    </table></div>
    <div class="receipt-total">
        <div><span>សរុប USD</span><strong>${{ number_format((float) $sale->total_usd, 2) }}</strong></div>
        <div><span>សរុប KHR តាមអត្រាវិក្កយបត្រ</span><strong>៛{{ number_format($totalKhr) }}</strong></div>
        <div><span>ទទួលបាន</span><strong>${{ number_format((float) $sale->paid_usd, 2) }} + ៛{{ number_format($sale->paid_khr) }}</strong></div>
        <div><span>អត្រាប្តូរ</span><strong>1 USD = {{ number_format($sale->exchange_rate_khr_per_usd) }} KHR</strong></div>
        <div><span>អាប់ជាដុល្លារ</span><strong>${{ number_format((float) $sale->change_usd, 2) }}</strong></div>
    </div>
    <p class="receipt-thanks">សូមអរគុណ និងសូមអញ្ជើញមកម្តងទៀត!</p>
</section>
<style>
    .receipt-head{display:flex;justify-content:space-between;gap:20px;align-items:flex-start;padding-bottom:18px;border-bottom:1px dashed #cbd3e1;margin-bottom:16px}
    .brand-mark{font-size:25px;font-weight:850;color:#3157c8}.receipt-meta{text-align:right;font-size:13px;line-height:1.8}
    .receipt-total{max-width:420px;margin:20px 0 0 auto;display:grid;gap:8px}.receipt-total div{display:flex;justify-content:space-between;gap:12px}
    .receipt-thanks{text-align:center;margin:24px 0 0;color:#3157c8;font-weight:700}
    @media print{body{background:#fff}.sidebar,.top,.alert,.actions{display:none!important}.shell{display:block}main{padding:0}.card{border:0;box-shadow:none;padding:0}.receipt{max-width:760px;margin:0 auto}.receipt-thanks{color:#000}}
</style>
@endsection
