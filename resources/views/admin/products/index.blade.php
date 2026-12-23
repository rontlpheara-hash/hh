@extends('layouts.admin')

@section('title', 'ទំនិញ និងស្តុក')
@section('heading', 'ទំនិញ និងស្តុក')
@section('top-action')
    <a class="btn" href="{{ route('admin.products.create') }}">+ បន្ថែមទំនិញ</a>
@endsection

@section('body')
    @include('layouts.admin-nav')
@endsection

@section('content')
<section class="card">
    <form method="get" class="row" style="margin-bottom:18px">
        <input name="search" value="{{ request('search') }}" placeholder="ស្វែងរកឈ្មោះ ឬ SKU" style="max-width:280px">
        <select name="category_id" style="max-width:220px">
            <option value="">គ្រប់ប្រភេទ</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="stock" style="max-width:180px">
            <option value="">គ្រប់កម្រិតស្តុក</option>
            <option value="low" @selected(request('stock') === 'low')>ជិតអស់/អស់</option>
        </select>
        <button class="btn secondary" type="submit">ស្វែងរក</button>
        <a class="btn secondary" href="{{ route('admin.products.index') }}">សម្អាត</a>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>SKU</th><th>ឈ្មោះទំនិញ</th><th>ប្រភេទ</th><th>ថ្លៃដើម</th><th>តម្លៃលក់</th><th>ស្តុក</th><th>កម្រិតជូនដំណឹង</th><th>កែសម្រួលស្តុក</th><th>សកម្មភាព</th></tr></thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->sku }}</td><td><strong>{{ $product->name }}</strong></td><td>{{ $product->category->name }}</td>
                    <td>${{ number_format((float) $product->cost_price_usd, 2) }}</td><td>${{ number_format((float) $product->selling_price_usd, 2) }}</td>
                    <td><span class="badge {{ $product->quantity <= $product->reorder_level ? 'low' : '' }}">{{ $product->quantity }}</span></td>
                    <td>{{ $product->reorder_level }}</td>
                    <td>
                        <form class="inline-form" method="post" action="{{ route('admin.products.stock', $product) }}">
                            @csrf
                            <select name="movement_type" aria-label="ប្រភេទកែស្តុក">
                                <option value="stock_in">បន្ថែម</option><option value="stock_out">ដក</option>
                            </select>
                            <input name="quantity" type="number" min="1" max="1000000" placeholder="ចំនួន" required aria-label="ចំនួន">
                            <input name="reason" maxlength="255" placeholder="មូលហេតុ" required aria-label="មូលហេតុ">
                            <button class="btn" type="submit">រក្សាទុក</button>
                        </form>
                    </td>
                    <td>
                        <div class="actions">
                            <a class="btn secondary" href="{{ route('admin.products.edit', $product) }}">កែប្រែ</a>
                            <form method="post" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('តើអ្នកចង់លុបទំនិញនេះមែនទេ?')">
                                @csrf @method('delete')
                                <button class="btn danger" type="submit">លុប</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="muted">មិនមានទំនិញដែលត្រូវនឹងការស្វែងរកទេ។</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $products->links() }}</div>
</section>
@endsection
