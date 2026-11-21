<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #6c7a8d; color: white; padding: 20px 0; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 10px 20px; border: none; background: none; width: 100%; text-align: left; }
        .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: white; }
        .sidebar h4 { padding: 0 20px; margin-bottom: 20px; }
        .sidebar small { padding: 0 20px; color: #d1d1d1; }
    </style>
    @livewireStyles
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4>My Blog App</h4>
            @auth
                <small>Logged in as<br><b>{{ auth()->user()->name }}</b></small>
            @endauth
            <hr>
            <small>MENU</small>
            <a href="/users" class="{{ request()->is('users*') ? 'active' : '' }}">User Management</a>
            <a href="/blog" class="{{ request()->is('blog') ? 'active' : '' }}">Blog Posts</a>
            <a href="/my-posts" class="{{ request()->is('my-posts') ? 'active' : '' }}">My Posts</a>
            <a href="/community-posts" class="{{ request()->is('community-posts') ? 'active' : '' }}">Community Posts</a>
            <hr>
            <small>ACCOUNT</small>
            @auth
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:white; padding:10px 20px; width:100%; text-align:left;">Logout</button>
                </form>
            @else
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            @endauth
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex gap-3 mb-4">
                <a href="/users" style="text-decoration:none; color:#333;">Home</a>
                <a href="/blog" style="text-decoration:none; color:#333;">Blog</a>
            </div>
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@livewireScripts
</body>
</html>