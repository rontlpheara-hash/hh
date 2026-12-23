@extends('layouts.admin')
@section('title', 'អ្នកផ្គត់ផ្គង់')
@section('heading', 'អ្នកផ្គត់ផ្គង់')
@section('top-action')
    <a class="btn" href="{{ route('admin.suppliers.create') }}">+ បន្ថែមអ្នកផ្គត់ផ្គង់</a>
@endsection
@section('body') @include('layouts.admin-nav') @endsection
@section('content')
<section class="card">
    <form method="get" class="row" style="margin-bottom:16px">
        <input name="search" value="{{ request('search') }}" placeholder="ស្វែងរកអ្នកផ្គត់ផ្គង់ ឬទូរស័ព្ទ" style="max-width:340px">
        <button class="btn secondary" type="submit">ស្វែងរក</button>
        <a class="btn secondary" href="{{ route('admin.suppliers.index') }}">សម្អាត</a>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>ក្រុមហ៊ុន/ឈ្មោះ</th><th>អ្នកទំនាក់ទំនង</th><th>ទូរស័ព្ទ</th><th>អ៊ីមែល</th><th>ការទិញ</th><th>សកម្មភាព</th></tr></thead>
        <tbody>
        @forelse ($suppliers as $supplier)
            <tr>
                <td><strong>{{ $supplier->name }}</strong></td><td>{{ $supplier->contact_person ?: '—' }}</td>
                <td>{{ $supplier->phone ?: '—' }}</td><td>{{ $supplier->email ?: '—' }}</td><td>{{ $supplier->purchases_count }}</td>
                <td><div class="actions">
                    <a class="btn secondary" href="{{ route('admin.suppliers.edit', $supplier) }}">កែប្រែ</a>
                    <form method="post" action="{{ route('admin.suppliers.destroy', $supplier) }}" onsubmit="return confirm('លុបអ្នកផ្គត់ផ្គង់នេះ?')">
                        @csrf @method('delete')<button class="btn danger" type="submit">លុប</button>
                    </form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">មិនទាន់មានអ្នកផ្គត់ផ្គង់ទេ។</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="pagination">{{ $suppliers->links() }}</div>
</section>
@endsection
