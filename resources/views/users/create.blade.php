@extends('layouts.admin')
@section('title', 'Create User')
@section('content')

<div class="mb-4">
  <h2 class="fw-bold mb-1">Create User 👥</h2>
  <p class="text-muted mb-0">Add a new user to the system</p>
</div>

<div class="card p-4" style="max-width:650px;">
  <form action="/users" method="POST">
    @csrf
    <div class="mb-3">
      <label class="form-label fw-semibold">Full Name</label>
      <input type="text" name="name" class="form-control" style="border-radius:12px; padding:12px;" placeholder="Ex. Juan Dela Cruz" required>
    </div>
    <div class="mb-3">
      <label class="form-label fw-semibold">Email Address</label>
      <input type="email" name="email" class="form-control" style="border-radius:12px; padding:12px;" placeholder="Ex. juan@gmail.com" required>
    </div>
    <div class="mb-4">
      <label class="form-label fw-semibold">Password</label>
      <input type="password" name="password" class="form-control" style="border-radius:12px; padding:12px;" placeholder="Enter password" required>
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary" style="border-radius:999px; padding:10px 28px; font-weight:600;">Save User</button>
      <a href="/users" class="btn btn-light" style="border-radius:999px; padding:10px 28px;">Cancel</a>
    </div>
  </form>
</div>

@endsection