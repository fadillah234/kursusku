<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('courses.index') }}">KursusKu</a>

        <div class="navbar-nav me-auto">
            <a class="nav-link" href="{{ route('courses.index') }}">Courses</a>
            @auth
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('profile') }}">Profil Saya</a>
            @endauth
        </div>

        <div class="d-flex align-items-center gap-2">
            @auth
                <span class="text-light small me-2">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
            @endauth
        </div>
    </div>
</nav>