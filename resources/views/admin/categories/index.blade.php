@extends('layouts.admin')

@section('title', 'ប្រភេទទំនិញ')
@section('heading', 'ប្រភេទទំនិញ')
@section('top-action')
    <a class="btn" href="{{ route('admin.categories.create') }}">+ បន្ថែមប្រភេទ</a>
@endsection

@section('body')
    @include('layouts.admin-nav')
@endsection

@section('content')
<section class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>ឈ្មោះប្រភេទ</th><th>ការពិពណ៌នា</th><th>ចំនួនទំនិញ</th><th>សកម្មភាព</th></tr></thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td>{{ $category->description ?: '—' }}</td>
                    <td>{{ $category->products_count }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn secondary" href="{{ route('admin.categories.edit', $category) }}">កែប្រែ</a>
                            <form method="post" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('តើអ្នកចង់លុបប្រភេទនេះមែនទេ?')">
                                @csrf @method('delete')
                                <button class="btn danger" type="submit">លុប</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">មិនទាន់មានប្រភេទទំនិញទេ។</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $categories->links() }}</div>
</section>
@endsection
