{{-- TOPBAR / NAVBAR --}}
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    {{-- Left links --}}
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="/users" class="nav-link">Home</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="/blog" class="nav-link">Blog</a>
        </li>
    </ul>

    {{-- Search Form --}}
    <form class="form-inline ml-3" action="/users" method="GET">
        <div class="input-group input-group-sm">
            <input class="form-control form-control-navbar" type="search" name="search" placeholder="Search users..." value="{{ request('search') }}">
            <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </form>

    {{-- Right links --}}
    <ul class="navbar-nav ml-auto">
        {{-- Notifications --}}
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-bell"></i>
                <span class="badge badge-warning navbar-badge">1</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">1 Notification</span>
                <div class="dropdown-divider"></div>
                <a href="/blog" class="dropdown-item">
                    <i class="fas fa-blog mr-2"></i> New Blog Post
                    <span class="float-right text-muted text-sm">Just now</span>
                </a>
            </div>
        </li>

        {{-- User Dropdown --}}
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Guest') }}&background=007bff&color=fff" class="img-circle elevation-1" alt="User" style="width: 30px; height: 30px; object-fit: cover;">
                <span class="d-none d-md-inline ml-1">Hi, {{ auth()->user()->name ?? 'Guest' }}</span>
                <i class="fas fa-angle-down ml-1"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <a href="#" class="dropdown-item">
                    <i class="fas fa-user mr-2"></i> My Profile
                </a>
                <div class="dropdown-divider"></div>
                @auth
                <a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                @else
@if(Route::has('login'))
<a href="{{ route('login') }}" class="dropdown-item">
    <i class="fas fa-sign-in-alt mr-2"></i> Login
</a>
@endif
@if(Route::has('register'))
<a href="{{ route('register') }}" class="dropdown-item">
    <i class="fas fa-user-plus mr-2"></i> Register
</a>
@endif
@endauth