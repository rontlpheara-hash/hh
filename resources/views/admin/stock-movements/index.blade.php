@extends('layouts.admin')

@section('title', 'ប្រវត្តិស្តុក')
@section('heading', 'ប្រវត្តិស្តុក')

@section('body')
    @include('layouts.admin-nav')
@endsection

@section('content')
<section class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>កាលបរិច្ឆេទ</th><th>ទំនិញ</th><th>ប្រភេទចលនា</th><th>ចំនួនផ្លាស់ប្តូរ</th><th>ស្តុកក្រោយកែ</th><th>មូលហេតុ</th><th>អ្នកកែប្រែ</th></tr></thead>
            <tbody>
            @forelse ($movements as $movement)
                <tr>
                    <td>{{ $movement->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $movement->product->name }} <span class="muted">({{ $movement->product->sku }})</span></td>
                    <td>{{ ['opening' => 'ស្តុកដំបូង', 'stock_in' => 'បន្ថែមស្តុក', 'stock_out' => 'ដកស្តុក', 'purchase' => 'ទិញចូល', 'sale' => 'លក់'][$movement->movement_type] ?? $movement->movement_type }}</td>
                    <td>{{ $movement->quantity_delta > 0 ? '+' : '' }}{{ $movement->quantity_delta }}</td>
                    <td>{{ $movement->stock_after }}</td><td>{{ $movement->reason }}</td><td>{{ $movement->user->name }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">មិនទាន់មានប្រវត្តិស្តុកទេ។</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $movements->links() }}</div>
</section>
@endsection
