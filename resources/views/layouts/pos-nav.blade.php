<div class="shell">
    <aside class="sidebar">
        <div class="brand">ហាង<span class="brand-sub">POS & សេវាអតិថិជន</span></div>
        <nav class="nav">
            <a href="{{ route('pos.create') }}">🛒 លក់ទំនិញ</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}">▦ ផ្ទាំង Admin</a>
                <a href="{{ route('admin.sales.index') }}">▤ ប្រវត្តិលក់</a>
            @endif
            <form method="post" action="{{ route('logout') }}" class="logout">
                @csrf
                <button type="submit">⇥ ចាកចេញ ({{ auth()->user()->name }})</button>
            </form>
        </nav>
    </aside>
    <main>
        <div class="top">
            <div>
                <h1>@yield('heading')</h1>
                <div class="muted">@yield('subheading', 'ប្រព័ន្ធលក់ និងគ្រប់គ្រងហាង')</div>
            </div>
            @yield('top-action')
        </div>
        @if (session('success'))<div class="alert success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert error">{{ session('error') }}</div>@endif
        @if ($errors->any())
            <div class="alert error"><ul style="margin:0;padding-left:20px">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
