@extends('layouts.admin')
@section('title', 'User Management')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h2 class="fw-bold mb-1">User Management 👥</h2>
    <p class="text-muted mb-0">Manage all registered users</p>
  </div>
  <a href="/users/create" class="btn btn-primary" style="border-radius:999px; padding:8px 20px; font-weight:600;">+ Create User</a>
</div>

<div class="card p-0 overflow-hidden">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead style="background:#f8fafc;">
        <tr><th class="ps-4">Name</th><th>Email</th><th>Created</th><th class="text-end pe-4">Actions</th></tr>
      </thead>
      <tbody>
      @forelse($users as $user)
        <tr>
          <td class="ps-4">
            <div class="d-flex align-items-center gap-2">
              <span style="width:38px;height:38px;border-radius:50%;background:#2563eb;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;">{{ strtoupper(substr($user->name,0,1)) }}</span>
              <b>{{ $user->name }}</b>
            </div>
          </td>
          <td>{{ $user->email }}</td>
          <td>{{ $user->created_at->format('M d, Y') }}</td>
          <td class="text-end pe-4">
            <a href="/users/{{ $user->id }}" class="btn btn-info btn-sm" style="border-radius:999px;">View</a>
            <a href="/users/{{ $user->id }}/edit" class="btn btn-warning btn-sm" style="border-radius:999px;">Edit</a>
            <form action="/users/{{ $user->id }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this user?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" style="border-radius:999px;">Delete</button></form>
          </td>
        </tr>
      @empty
        <tr><td colspan="4" class="text-center py-5"><h5>No users yet</h5><p class="text-muted">Click Create User to add one.</p></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection