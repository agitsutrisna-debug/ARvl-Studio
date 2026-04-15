<div class="navbar">
    <div class="navbar-left">
        @if(auth()->check() && auth()->user()->role === 'admin')
            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu">
                <i class="fas fa-bars"></i>
            </button>
        @endif
        <div class="page-heading">
            <h3 class="page-title">@yield('page-title', 'Dashboard')</h3>
            <p class="page-subtitle">@yield('page-subtitle', 'Selamat datang di admin dashboard')</p>
        </div>
    </div>

    <div class="navbar-right">
        <div class="user-pill">
            <span class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </span>
            <div class="user-meta">
                <strong>{{ auth()->user()->name ?? 'User' }}</strong>
                <small>{{ ucfirst(auth()->user()->role ?? 'User') }}</small>
            </div>
        </div>

        <a href="/logout" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>
</div>