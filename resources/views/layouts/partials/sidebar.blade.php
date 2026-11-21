{{-- SIDEBAR --}}
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    {{-- Brand Logo --}}
    <a href="/users" class="brand-link">
        <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">My Blog App</span>
    </a>

    {{-- Sidebar --}}
    <div class="sidebar">
        {{-- User Panel --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Guest') }}&background=007bff&color=fff" class="img-circle elevation-2" alt="User">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ auth()->user()->name ?? 'Guest' }}</a>
                <small class="text-muted d-block">{{ auth()->user()->email ?? 'Not logged in' }}</small>
            </div>
        </div>

        {{-- Sidebar Menu --}}
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-header">MAIN MENU</li>

                <li class="nav-item">
                    <a href="/users" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>User Management</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/blog" class="nav-link {{ request()->is('blog*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-blog"></i>
                        <p>Blog Posts</p>
                        <span class="right badge badge-success">New</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/blog" class="nav-link">
                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>My Posts</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/blog" class="nav-link">
                        <i class="nav-icon fas fa-globe"></i>
                        <p>Community Posts</p>
                    </a>
                </li>

                <li class="nav-header">ACCOUNT</li>

                
@guest
@if(Route::has('login'))
<li class="nav-item">
    <a href="{{ route('login') }}" class="nav-link">
        <i class="nav-icon fas fa-sign-in-alt"></i>
        <p>Login</p>
    </a>
</li>
@endif
@if(Route::has('register'))
<li class="nav-item">
    <a href="{{ route('register') }}" class="nav-link">
        <i class="nav-icon fas fa-user-plus"></i>
        <p>Register</p>
    </a>
</li>
@endif
@else
<li class="nav-item">
    <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
        <i class="nav-icon fas fa-sign-out-alt"></i>
        <p>Logout</p>
    </a>
    @if(Route::has('logout'))
    <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    @endif
</li>
@endguest