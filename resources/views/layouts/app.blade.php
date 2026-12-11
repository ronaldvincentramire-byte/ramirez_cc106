<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdminLTE 4 | Starter Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    {{-- TOP NAVBAR - YUNG MAY SEARCH SA PICTURE MO --}}
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" data-lte-toggle="sidebar" href="#"><i class="bi bi-list"></i></a></li>
                <li class="nav-item d-none d-md-block"><a href="{{ route('dashboard') }}" class="nav-link">Home</a></li>
                <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Contact</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <form class="form-inline" style="display:flex; align-items:center; gap:5px;">
                        <div class="input-group input-group-sm">
                            <input class="form-control form-control-navbar" type="search" placeholder="Search..." aria-label="Search">
                            <button class="btn btn-navbar" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                    </form>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" data-bs-toggle="dropdown" href="#"><i class="bi bi-chat-text"></i></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" data-bs-toggle="dropdown" href="#"><i class="bi bi-bell-fill"></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-lte-toggle="fullscreen"><i class="bi bi-arrows-fullscreen"></i></a>
                </li>
                <li class="nav-item">
                    <span class="nav-link">{{ Auth::user()->name ?? 'Daryl' }}</span>
                </li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-danger mt-1">Logout</button></form>
                </li>
            </ul>
        </div>
    </nav>

    {{-- SIDEBAR - YUNG NASA KALIWA SA PICTURE MO --}}
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="brand-link">
                <img src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/assets/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image opacity-75 shadow">
                <span class="brand-text fw-light">AdminLTE 4</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link"><i class="nav-icon bi bi-speedometer"></i><p>Dashboard<i class="nav-arrow bi bi-chevron-right"></i></p></a>
                    </li>
                    <li class="nav-item menu-open">
                        <a href="#" class="nav-link active"><i class="nav-icon bi bi-box-seam-fill"></i><p>Starter Pages<i class="nav-arrow bi bi-chevron-down"></i></p></a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Starter Page</p></a></li>
                            <li class="nav-item"><a href="{{ route('users.index') }}" class="nav-link active"><i class="nav-icon bi bi-circle"></i><p>User Management</p></a></li>
                            <li class="nav-item"><a href="{{ route('posts.index') }}" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Posts</p></a></li>
                            <li class="nav-item"><a href="{{ route('blog.index') }}" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Blog</p></a></li>
                        </ul>
                    </li>
                    <li class="nav-header">EXAMPLES</li>
                    <li class="nav-item"><a href="{{ route('users.create') }}" class="nav-link"><i class="nav-icon bi bi-plus-circle"></i><p>Create User</p></a></li>
                    <li class="nav-item"><a href="{{ route('posts.create') }}" class="nav-link"><i class="nav-icon bi bi-plus-circle"></i><p>Create Post</p></a></li>
                    <li class="nav-item"><a href="{{ route('blog.create') }}" class="nav-link"><i class="nav-icon bi bi-plus-circle"></i><p>Create Blog</p></a></li>
                    <li class="nav-header">LABELS</li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-circle text-danger"></i><p class="text">Important</p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-circle text-warning"></i><p>Warning</p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-circle text-info"></i><p>Informational</p></a></li>
                </ul>
            </nav>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6"><h3 class="mb-0">@yield('title', 'Starter Page')</h3></div>
                    <div class="col-sm-6"><ol class="breadcrumb float-sm-end"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li><li class="breadcrumb-item active" aria-current="page">@yield('title', 'Starter Page')</li></ol></div>
                </div>
            </div>
        </div>
        <div class="app-content"><div class="container-fluid">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @yield('content')
        </div></div>
    </main>

    <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Anything you want</div>
        <strong>Copyright &copy; 2014-2026 <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.</strong> All rights reserved.
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>
</body>
</html>