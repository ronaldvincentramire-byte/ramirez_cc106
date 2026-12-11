@extends('layouts.app')
@section('title', 'Starter Page')
@section('content')
<div class="row"><div class="col-md-6">
<h4 class="mb-3">User Management</h4>
<div class="card card-warning"><div class="card-header"><h3 class="card-title">Edit User</h3></div>
<form method="POST" action="{{ route('users.update', $user) }}">@csrf @method('PUT')<div class="card-body">
<div class="mb-3"><label>Name</label><input name="name" value="{{ $user->name }}" class="form-control" required></div>
<div class="mb-3"><label>Email</label><input name="email" type="email" value="{{ $user->email }}" class="form-control" required></div>
<div class="mb-3"><label>New Password (optional)</label><input name="password" type="password" class="form-control"></div>
</div><div class="card-footer"><button class="btn btn-warning">Update</button> <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a></div></form></div>
</div></div>
@endsection