<!DOCTYPE html>
<html><head><title>Register</title><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head>
<body class="bg-light"><div class="container mt-5" style="max-width:450px;"><div class="card"><div class="card-body">
<h4>Register</h4>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="/register">@csrf
<input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<input type="password" name="password_confirmation" class="form-control mb-2" placeholder="Confirm Password" required>
<button class="btn btn-primary w-100">Register</button>
</form>
<p class="mt-2 text-center">Have account? <a href="/login">Login</a></p>
</div></div></div></body></html>