@extends('layouts.admin')
@section('title', 'អតិថិជន')
@section('heading', 'អតិថិជន')
@section('top-action')
    <a class="btn" href="{{ route('admin.customers.create') }}">+ បន្ថែមអតិថិជន</a>
@endsection
@section('body') @include('layouts.admin-nav') @endsection
@section('content')
<section class="card">
    <form method="get" class="row" style="margin-bottom:16px">
        <input name="search" value="{{ request('search') }}" placeholder="ស្វែងរកឈ្មោះ ទូរស័ព្ទ ឬអ៊ីមែល" style="max-width:380px">
        <button class="btn secondary" type="submit">ស្វែងរក</button>
        <a class="btn secondary" href="{{ route('admin.customers.index') }}">សម្អាត</a>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ឈ្មោះ</th><th>ទូរស័ព្ទ</th><th>អ៊ីមែល</th><th>អាសយដ្ឋាន</th><th>វិក្កយបត្រលក់</th><th>សកម្មភាព</th></tr></thead>
            <tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td><strong>{{ $customer->name }}</strong></td><td>{{ $customer->phone ?: '—' }}</td>
                    <td>{{ $customer->email ?: '—' }}</td><td>{{ $customer->address ?: '—' }}</td><td>{{ $customer->sales_count }}</td>
                    <td><div class="actions">
                        <a class="btn secondary" href="{{ route('admin.customers.edit', $customer) }}">កែប្រែ</a>
                        <form method="post" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('លុបអតិថិជននេះ?')">
                            @csrf @method('delete')<button class="btn danger" type="submit">លុប</button>
                        </form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">មិនទាន់មានអតិថិជនទេ។</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $customers->links() }}</div>
</section>
@endsection
