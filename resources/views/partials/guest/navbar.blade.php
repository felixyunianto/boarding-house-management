<nav class="guest-navbar">
    <div class="guest-navbar-wrapper">

        <!-- BRAND -->
        <a href="{{ route('landing') }}" class="guest-brand">
            <div class="guest-brand-icon">
                <i class="mdi mdi-home-city"></i>
            </div>

            <div class="guest-brand-content">
                <h1>JagaCost</h1>
                <span>Kost Management</span>
            </div>
        </a>
        
        <!-- MENU -->
        <div class="guest-navbar-menu">
            <a href="#features">
                Fitur
            </a>
            <a href="#workflow">
                Cara Kerja
            </a>
            <a href="#pricing">
                Harga
            </a>

            @auth
                @php
                    $role = session('role');
                @endphp

                @if ($role === 'super_admin')
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="guest-navbar-button">

                        Dashboard

                    </a>
                @elseif ($role === 'owner')
                    <a
                        href="{{ route('owner.dashboard') }}"
                        class="guest-navbar-button">

                        Dashboard

                    </a>
                @elseif ($role === 'tenant')
                    <a
                        href="{{ route('tenant.dashboard', [
                            'tenant' => session('tenant_subdomain')
                        ]) }}"
                        class="guest-navbar-button">

                        Dashboard

                    </a>
                @endif
            @else
                <a href="{{ route('login') }}">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="guest-navbar-button">
                    Daftar Gratis
                </a>
            @endauth

        </div>

    </div>
</nav>