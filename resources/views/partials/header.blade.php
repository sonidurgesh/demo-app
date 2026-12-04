
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="{{ route('dashboard') }}">
            Laravel 13
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            @auth

                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('miners.*') ? 'active' : '' }}"
                           href="{{ route('miners.index') }}">
                            <i class="bi bi-cpu"></i> Miners
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                           href="{{ route('profile.show') }}">
                            <i class="bi bi-person-circle"></i> My Profile
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.audits.index') }}"
                            class="nav-link {{ request()->routeIs('admin.audits.*') ? 'active' : '' }}">

                            <i class="nav-icon fa fa-history"></i>

                            <p>Audit Logs</p>

                        </a>
                    </li>

                </ul>

                <div class="d-flex align-items-center gap-2">

                    <span class="text-white me-2">
                        {{ auth()->user()->name }}
                    </span>

                    <a href="{{ route('security.two-factor') }}"
                       class="btn btn-outline-info btn-sm">
                        <i class="bi bi-shield-lock"></i> Security / 2FA
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="btn btn-outline-light btn-sm">
                            Logout
                        </button>
                    </form>

                </div>

            @endauth

        </div>
    </div>
</nav>
