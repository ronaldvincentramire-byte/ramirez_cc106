<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>AdminLTE 4 | Log in</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css"></head>
<body class="login-page bg-body-secondary"><div class="login-box"><div class="card card-outline card-primary"><div class="card-header text-center"><a href="#" class="h1"><b>Admin</b>LTE</a></div><div class="card-body">
<p class="login-box-msg">Sign in to start your session</p>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login') }}">@csrf
<div class="input-group mb-3"><input type="email" name="email" class="form-control" placeholder="Email" required><div class="input-group-text"><span class="bi bi-envelope"></span></div></div>
<div class="input-group mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required><div class="input-group-text"><span class="bi bi-lock-fill"></span></div></div>
<button class="btn btn-primary w-100">Sign In</button>
</form><p class="mt-3 text-center"><a href="{{ route('register') }}">Register a new membership</a></p>
</div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script></body></html>