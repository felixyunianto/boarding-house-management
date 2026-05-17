@php
    $menus = config("sidebar.$sidebar", []);
@endphp

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="mdi mdi-home-city"></i>
        </div>

        <div>
            <h2>JagaKost</h2>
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