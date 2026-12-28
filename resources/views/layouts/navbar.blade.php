<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container-fluid">
        @auth
            <button class="btn btn-primary d-md-none me-2 app-sidebar-toggle" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#sidebarCollapse"
                aria-controls="sidebarCollapse" aria-label="Open navigation">
                <i class="bi bi-list"></i>
            </button>
        @endauth

        <!-- Brand -->
        <a class="navbar-brand fw-bold text-primary me-auto" href="{{ auth()->check() ? route('dashboard') : route('login') }}">Lawyer Case Diary</a>

        <!-- Right side content -->
        <div class="d-flex align-items-center navbar-actions">
            @auth
                <span class="navbar-text fw-medium d-none d-lg-inline me-3">
                    <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }} ({{ Auth::user()->role }})
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-flex">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Logout">
                        <i class="bi bi-box-arrow-right me-sm-1"></i>
                        <span class="d-none d-sm-inline">Logout</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm me-1">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
            @endauth
        </div>
    </div>
</nav>
