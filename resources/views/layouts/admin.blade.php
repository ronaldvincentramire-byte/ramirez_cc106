<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>RAMIREZ | @yield('title', 'Dashboard')</title>

{{-- Bootstrap + FontAwesome via CDN - hindi na kailangan ng Vite --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
  body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }
  .sidebar { width: 260px; min-height: 100vh; background: #0f2043; position: fixed; left: 0; top: 0; padding: 20px; z-index: 1000; }
  .sidebar a { color: #cbd5e1; text-decoration: none; display: block; padding: 11px 14px; border-radius: 10px; margin-bottom: 4px; font-size: 15px; }
  .sidebar a:hover, .sidebar a.active { background: #2563eb; color: #fff; }
  .sidebar .brand { color: #fff; font-weight: 800; font-size: 19px; letter-spacing: 1px; padding: 5px 10px 20px; border-bottom: 1px solid rgba(255,255,255,.15); margin-bottom: 20px; }
  .sidebar .label { color: #64748b; font-size: 11px; letter-spacing: 1.5px; padding: 15px 10px 5px; font-weight: 700; }
  .main { margin-left: 260px; padding: 30px; }
  .stat-card { background: #fff; border-radius: 16px; padding: 22px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,.05); }
  .stat-card h2 { font-weight: 800; font-size: 36px; margin: 0; }
  .btn-pill { border-radius: 999px !important; padding: 8px 20px !important; font-weight: 600; }
  .card { border-radius: 16px !important; border: none !important; box-shadow: 0 4px 20px rgba(0,0,0,.05) !important; }
  @media(max-width: 768px){ .sidebar{ width: 100%; position: relative; min-height: auto; } .main{ margin-left: 0; } }
</style>
</head>
<body>

<div class="sidebar">
  <div class="brand">🚀 RAMIREZ <span style="color:#60a5fa">CC106</span></div>
  <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge-high me-2"></i> Dashboard</a>
  <a href="/users" class="{{ request()->is('users*') ? 'active' : '' }}"><i class="fa-solid fa-users me-2"></i> User Management</a>
  <a href="/posts" class="{{ request()->is('posts*') ? 'active' : '' }}"><i class="fa-solid fa-pen-to-square me-2"></i> Posts</a>
  <a href="/blog" class="{{ request()->is('blog*') ? 'active' : '' }}"><i class="fa-solid fa-newspaper me-2"></i> Blog</a>

  <div class="label">QUICK ACTIONS</div>
  <a href="/users/create">+ Create User</a>
  <a href="/posts/create">+ Create Post</a>
  <a href="/blog/create">+ Create Blog</a>

  <div class="label">ACCOUNT</div>
  <a href="/profile"><i class="fa-solid fa-user me-2"></i> {{ auth()->user()->name ?? 'My Profile' }}</a>
  <form action="/logout" method="POST">@csrf<button style="background:none;border:none;color:#fca5a5;width:100%;text-align:left;padding:11px 14px;"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</button></form>
</div>

<div class="main">
  @yield('content')
  <p class="text-center text-muted mt-5 small">RAMIREZ - CC106 BSIS 3E | Ronald Vincent Ramirez</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>