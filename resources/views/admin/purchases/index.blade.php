@extends('layouts.admin')
@section('title', 'ការទិញចូល')
@section('heading', 'ការទិញចូល')
@section('top-action')
    <a class="btn" href="{{ route('admin.purchases.create') }}">+ កត់ត្រាការទិញចូល</a>
@endsection
@section('body') @include('layouts.admin-nav') @endsection
@section('content')
<section class="card">
    <div class="table-wrap"><table>
        <thead><tr><th>វិក្កយបត្រ</th><th>កាលបរិច្ឆេទ</th><th>អ្នកផ្គត់ផ្គង់</th><th>មុខទំនិញ</th><th>សរុប (USD)</th><th>កត់ត្រាដោយ</th></tr></thead>
        <tbody>
        @forelse ($purchases as $purchase)
            <tr>
                <td><a href="{{ route('admin.purchases.show', $purchase) }}">{{ $purchase->invoice_number }}</a></td>
                <td>{{ $purchase->purchased_at->format('Y-m-d') }}</td><td>{{ $purchase->supplier->name }}</td>
                <td>{{ $purchase->items_count }}</td><td><strong>${{ number_format((float) $purchase->total_usd, 2) }}</strong></td>
                <td>{{ $purchase->creator->name }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">មិនទាន់មានការទិញចូលទេ។</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="pagination">{{ $purchases->links() }}</div>
</section>
@endsection
