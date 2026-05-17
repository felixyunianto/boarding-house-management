<nav class="navbar">
    <div>
        <h1 class="navbar-title">
            @yield('page_title', 'Dashboard')
        </h1>

        <p class="navbar-subtitle">
            @yield('page_description', 'Kelola data aplikasi Anda.')
        </p>
    </div>

    <div class="navbar-actions">
        <div class="navbar-user">
            <div class="navbar-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>

            <div>
                <span class="navbar-name">
                    {{ auth()->user()->name ?? 'User' }}
                </span>

                <small class="navbar-role">
                    {{ auth()->user()->role ?? '-' }}
                </small>
            </div>
        </div>
    </div>
</nav>