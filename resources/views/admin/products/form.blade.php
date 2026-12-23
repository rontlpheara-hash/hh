@extends('layouts.admin')

@section('title', $product->exists ? 'កែទំនិញ' : 'បន្ថែមទំនិញ')
@section('heading', $product->exists ? 'កែទំនិញ' : 'បន្ថែមទំនិញ')

@section('body')
    @include('layouts.admin-nav')
@endsection

@section('content')
<section class="card" style="max-width:850px">
    @if ($categories->isEmpty())
        <div class="alert error">សូមបង្កើតប្រភេទទំនិញមុនពេលបន្ថែមទំនិញ។</div>
        <a class="btn" href="{{ route('admin.categories.create') }}">បង្កើតប្រភេទទំនិញ</a>
    @else
        <form method="post" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
            @csrf
            @if ($product->exists) @method('put') @endif
            <div class="form-grid">
                <div class="field">
                    <label for="name">ឈ្មោះទំនិញ <span class="muted">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $product->name) }}" maxlength="160" required>
                </div>
                <div class="field">
                    <label for="sku">SKU / លេខកូដ <span class="muted">*</span></label>
                    <input id="sku" name="sku" value="{{ old('sku', $product->sku) }}" maxlength="80" required>
                </div>
                <div class="field">
                    <label for="category_id">ប្រភេទ <span class="muted">*</span></label>
                    <select id="category_id" name="category_id" required>
                        <option value="">ជ្រើសរើសប្រភេទ</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="cost_price_usd">ថ្លៃដើម (USD) <span class="muted">*</span></label>
                    <input id="cost_price_usd" name="cost_price_usd" type="number" step="0.01" min="0" max="99999999.99" value="{{ old('cost_price_usd', $product->cost_price_usd ?? '0.00') }}" required>
                </div>
                <div class="field">
                    <label for="selling_price_usd">តម្លៃលក់ (USD) <span class="muted">*</span></label>
                    <input id="selling_price_usd" name="selling_price_usd" type="number" step="0.01" min="0" max="99999999.99" value="{{ old('selling_price_usd', $product->selling_price_usd ?? '0.00') }}" required>
                </div>
                <div class="field">
                    <label for="reorder_level">កម្រិតជូនដំណឹងស្តុកតិច <span class="muted">*</span></label>
                    <input id="reorder_level" name="reorder_level" type="number" min="0" max="1000000" value="{{ old('reorder_level', $product->reorder_level ?? 0) }}" required>
                </div>
                @if ($product->exists)
                    <div class="field">
                        <label>ស្តុកបច្ចុប្បន្ន</label>
                        <input value="{{ $product->quantity }}" disabled>
                        <span class="muted">ប្រើទម្រង់កែសម្រួលស្តុក ដើម្បីរក្សាប្រវត្តិចលនា។</span>
                    </div>
                @else
                    <div class="field">
                        <label for="initial_quantity">ស្តុកដំបូង <span class="muted">*</span></label>
                        <input id="initial_quantity" name="initial_quantity" type="number" min="0" max="1000000" value="{{ old('initial_quantity', 0) }}" required>
                    </div>
                @endif
            </div>
            <div class="actions">
                <button class="btn" type="submit">រក្សាទុក</button>
                <a class="btn secondary" href="{{ route('admin.products.index') }}">ត្រឡប់ក្រោយ</a>
            </div>
        </form>
    @endif
</section>
@endsection
