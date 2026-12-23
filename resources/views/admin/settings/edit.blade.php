@extends('layouts.admin')
@section('title', 'ការកំណត់ហាង')
@section('heading', 'ការកំណត់ហាង')
@section('body') @include('layouts.admin-nav') @endsection
@section('content')
<section class="card" style="max-width:700px">
    <h2>អត្រាប្តូរប្រាក់</h2>
    <p class="muted">តម្លៃទំនិញ និងរបាយការណ៍រក្សាទុកជាដុល្លារ។ អត្រានេះប្រើសម្រាប់បង្ហាញសរុបជារៀល និងគណនាការទូទាត់រៀល។ អត្រាត្រូវបានរក្សាទុកជាមួយវិក្កយបត្រនីមួយៗ។</p>
    <form method="post" action="{{ route('admin.settings.update') }}">
        @csrf @method('put')
        <div class="field">
            <label for="usd_khr_rate">រៀលក្នុង 1 USD (KHR/USD) *</label>
            <input id="usd_khr_rate" name="usd_khr_rate" type="number" min="1" max="100000" step="1" value="{{ old('usd_khr_rate', $exchangeRate) }}" required>
        </div>
        <button class="btn" type="submit">រក្សាទុកអត្រា</button>
    </form>
    @if (! $exchangeRate)
        <div class="alert error" style="margin-top:16px">មិនទាន់កំណត់អត្រាទេ។ សូមកំណត់មុនពេលប្រើ POS។</div>
    @endif
</section>
@endsection
