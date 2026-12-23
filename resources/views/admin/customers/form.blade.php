@extends('layouts.admin')
@section('title', $customer->exists ? 'កែអតិថិជន' : 'បន្ថែមអតិថិជន')
@section('heading', $customer->exists ? 'កែអតិថិជន' : 'បន្ថែមអតិថិជន')
@section('body') @include('layouts.admin-nav') @endsection
@section('content')
<section class="card" style="max-width:760px">
    <form method="post" action="{{ $customer->exists ? route('admin.customers.update', $customer) : route('admin.customers.store') }}">
        @csrf @if ($customer->exists) @method('put') @endif
        <div class="form-grid">
            <div class="field"><label for="name">ឈ្មោះ *</label><input id="name" name="name" value="{{ old('name', $customer->name) }}" maxlength="160" required></div>
            <div class="field"><label for="phone">ទូរស័ព្ទ</label><input id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" maxlength="40"></div>
            <div class="field"><label for="email">អ៊ីមែល</label><input id="email" name="email" type="email" value="{{ old('email', $customer->email) }}" maxlength="191"></div>
            <div class="field"><label for="address">អាសយដ្ឋាន</label><input id="address" name="address" value="{{ old('address', $customer->address) }}" maxlength="500"></div>
        </div>
        <div class="actions"><button class="btn" type="submit">រក្សាទុក</button><a class="btn secondary" href="{{ route('admin.customers.index') }}">ត្រឡប់ក្រោយ</a></div>
    </form>
</section>
@endsection
