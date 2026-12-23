@extends('layouts.admin')
@section('title', $supplier->exists ? 'កែអ្នកផ្គត់ផ្គង់' : 'បន្ថែមអ្នកផ្គត់ផ្គង់')
@section('heading', $supplier->exists ? 'កែអ្នកផ្គត់ផ្គង់' : 'បន្ថែមអ្នកផ្គត់ផ្គង់')
@section('body') @include('layouts.admin-nav') @endsection
@section('content')
<section class="card" style="max-width:760px">
    <form method="post" action="{{ $supplier->exists ? route('admin.suppliers.update', $supplier) : route('admin.suppliers.store') }}">
        @csrf @if ($supplier->exists) @method('put') @endif
        <div class="form-grid">
            <div class="field"><label for="name">ឈ្មោះអ្នកផ្គត់ផ្គង់ *</label><input id="name" name="name" value="{{ old('name', $supplier->name) }}" maxlength="160" required></div>
            <div class="field"><label for="contact_person">អ្នកទំនាក់ទំនង</label><input id="contact_person" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" maxlength="160"></div>
            <div class="field"><label for="phone">ទូរស័ព្ទ</label><input id="phone" name="phone" value="{{ old('phone', $supplier->phone) }}" maxlength="40"></div>
            <div class="field"><label for="email">អ៊ីមែល</label><input id="email" name="email" type="email" value="{{ old('email', $supplier->email) }}" maxlength="191"></div>
            <div class="field"><label for="address">អាសយដ្ឋាន</label><input id="address" name="address" value="{{ old('address', $supplier->address) }}" maxlength="500"></div>
        </div>
        <div class="actions"><button class="btn" type="submit">រក្សាទុក</button><a class="btn secondary" href="{{ route('admin.suppliers.index') }}">ត្រឡប់ក្រោយ</a></div>
    </form>
</section>
@endsection
