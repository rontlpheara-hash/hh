@extends('layouts.admin')
@section('title', 'ប្រវត្តិលក់')
@section('heading', 'ប្រវត្តិលក់')
@section('top-action')<a class="btn" href="{{ route('pos.create') }}">+ លក់ទំនិញ</a>@endsection
@section('body') @include('layouts.admin-nav') @endsection
@section('content')
<section class="card">
    <div class="table-wrap"><table>
        <thead><tr><th>វិក្កយបត្រ</th><th>ថ្ងៃ/ម៉ោង</th><th>អតិថិជន</th><th>អ្នកលក់</th><th>សរុប (USD)</th><th>ទូទាត់</th><th></th></tr></thead>
        <tbody>
        @forelse ($sales as $sale)
            <tr><td><strong>{{ $sale->invoice_number }}</strong></td><td>{{ $sale->sold_at->format('Y-m-d H:i') }}</td>
                <td>{{ $sale->customer?->name ?? 'អតិថិជនទូទៅ' }}</td><td>{{ $sale->cashier->name }}</td>
                <td>${{ number_format((float) $sale->total_usd, 2) }}</td>
                <td>${{ number_format((float) $sale->paid_usd, 2) }} + ៛{{ number_format($sale->paid_khr) }}</td>
                <td><a class="btn secondary" href="{{ route('pos.sales.show', $sale) }}">មើល/បោះពុម្ព</a></td></tr>
        @empty
            <tr><td colspan="7" class="muted">មិនទាន់មានប្រតិបត្តិការលក់ទេ។</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="pagination">{{ $sales->links() }}</div>
</section>
@endsection
