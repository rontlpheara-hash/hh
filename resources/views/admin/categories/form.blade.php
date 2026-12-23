@extends('layouts.admin')

@section('title', $category->exists ? 'កែប្រភេទទំនិញ' : 'បន្ថែមប្រភេទទំនិញ')
@section('heading', $category->exists ? 'កែប្រភេទទំនិញ' : 'បន្ថែមប្រភេទទំនិញ')

@section('body')
    @include('layouts.admin-nav')
@endsection

@section('content')
<section class="card" style="max-width:760px">
    <form method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists) @method('put') @endif
        <div class="field">
            <label for="name">ឈ្មោះប្រភេទ <span class="muted">*</span></label>
            <input id="name" name="name" value="{{ old('name', $category->name) }}" maxlength="120" required>
        </div>
        <div class="field">
            <label for="description">ការពិពណ៌នា</label>
            <textarea id="description" name="description" rows="4" maxlength="1000">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="actions">
            <button class="btn" type="submit">រក្សាទុក</button>
            <a class="btn secondary" href="{{ route('admin.categories.index') }}">ត្រឡប់ក្រោយ</a>
        </div>
    </form>
</section>
@endsection
