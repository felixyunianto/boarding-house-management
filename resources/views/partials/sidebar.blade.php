@php
$menus = config("sidebar.$sidebar", []);
@endphp

<aside class="sidebar">
    <button
        type="button"
        class="sidebar-toggle"
        id="sidebar-toggle"
        onclick="toggleSidebar()">

        <i class="mdi mdi-chevron-left"></i>

    </button>

    <div class="sidebar-brand">
        <div class="brand-icon">
            <img
                src="{{ asset('assets/images/logo.png') }}"
                alt="JagaCost Logo">
        </div>

        <div>
            <h2>JagaCost</h2>
            <span>Management</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        @foreach ($menus as $menu)
        @php
            $isTenantRoute = $menu['tenant_route'] ?? false;

            $url = $isTenantRoute
            ? route($menu['route'], ['tenant' => request()->route('tenant')])
            : route($menu['route']);

            $isActive = request()->routeIs($menu['active'] ?? $menu['route']);
        @endphp

        <li>
            <a href="{{ $url }}" class="sidebar-link {{ $isActive ? 'active' : '' }}">
                <i class="mdi {{ $menu['icon'] }}"></i>
                <span>{{ $menu['label'] }}</span>
            </a>
        </li>
        @endforeach
    </ul>

    <div class="sidebar-footer">
        <a
            href="{{ route('logout') }}"
            class="sidebar-link logout"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

            <i class="mdi mdi-logout"></i>
            <span>Logout</span>
        </a>

        <form id="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
        </form>
    </div>
</aside>