@extends('layouts.admin')

@section('title', 'ចូលប្រព័ន្ធ')

@section('body')
<div class="login-page">
    <div class="login-card">
        <div class="brand" style="padding:0 0 8px;color:#172554">ប្រព័ន្ធគ្រប់គ្រងហាង</div>
        <p class="muted" style="margin:0 0 24px">ចូលប្រើគណនី Admin ដើម្បីគ្រប់គ្រងទំនិញ និងស្តុក</p>
        @if ($errors->any())
            <div class="alert error">{{ $errors->first() }}</div>
        @endif
        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">អ៊ីមែល</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>
            <div class="field">
                <label for="password">ពាក្យសម្ងាត់</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <label class="row muted" style="margin:0 0 18px"><input type="checkbox" name="remember" value="1" style="width:auto"> ចងចាំការចូល</label>
            <button class="btn" type="submit" style="width:100%;padding:11px">ចូលប្រព័ន្ធ</button>
        </form>
    </div>
</div>
@endsection
