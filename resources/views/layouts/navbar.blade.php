<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/plugit">PLUG IT <span class="badge bg-primary ms-1">AR Admin</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                @if (auth()->check() && auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('plugit') ? 'active fw-semibold' : '' }}" href="/plugit">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('plugit/players*') ? 'active fw-semibold' : '' }}" href="/plugit/players">Progres &amp; Pemain</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('plugit/materials*') ? 'active fw-semibold' : '' }}" href="/plugit/materials">Materi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('plugit/cases*') ? 'active fw-semibold' : '' }}" href="/plugit/cases">Kasus</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <form action="/plugit/logout" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light">Logout ({{ auth()->user()->username }})</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link active" href="/plugit/login">Login Admin</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>
