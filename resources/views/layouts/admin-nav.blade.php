<div class="shell">
    <aside class="sidebar">
        <div class="brand">ហាង<span class="brand-sub">SHOP MANAGEMENT</span></div>
        <nav class="nav">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">▦ ផ្ទាំងគ្រប់គ្រង</a>
            <div class="nav-section">ទំនិញ និងស្តុក</div>
            <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">▧ ទំនិញ និងស្តុក</a>
            <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">▤ ប្រភេទទំនិញ</a>
            <a class="{{ request()->routeIs('admin.stock-movements.*') ? 'active' : '' }}" href="{{ route('admin.stock-movements.index') }}">↕ ប្រវត្តិស្តុក</a>
            <div class="nav-section">ប្រតិបត្តិការ</div>
            <a href="{{ route('pos.create') }}">🛒 POS លក់ទំនិញ</a>
            <a class="{{ request()->routeIs('admin.sales.*') ? 'active' : '' }}" href="{{ route('admin.sales.index') }}">▤ ប្រវត្តិលក់</a>
            <a class="{{ request()->routeIs('admin.purchases.*') ? 'active' : '' }}" href="{{ route('admin.purchases.index') }}">↙ ការទិញចូល</a>
            <div class="nav-section">ទំនាក់ទំនង និងរបាយការណ៍</div>
            <a class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">♙ អតិថិជន</a>
            <a class="{{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}" href="{{ route('admin.suppliers.index') }}">♧ អ្នកផ្គត់ផ្គង់</a>
            <a class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">▥ របាយការណ៍</a>
            <div class="nav-section">ប្រព័ន្ធ</div>
            <a class="{{ request()->routeIs('admin.staff.*') ? 'active' : '' }}" href="{{ route('admin.staff.index') }}">♧ បុគ្គលិក</a>
            <a class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}">⚙ ការកំណត់</a>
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
                <div class="muted">ប្រព័ន្ធគ្រប់គ្រងទំនិញ និងសារពើភណ្ឌ</div>
            </div>
            @yield('top-action')
        </div>
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert error">
                <ul style="margin:0;padding-left:20px">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif
