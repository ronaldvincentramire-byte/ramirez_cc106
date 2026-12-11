@extends('layouts.app')
@section('title', 'Starter Page')
@section('content')
<div class="row"><div class="col-md-6">
<h4 class="mb-3">User Management</h4>
<div class="card card-info"><div class="card-header"><h3 class="card-title">User Details</h3></div><div class="card-body">
<p><strong>Name:</strong> {{ $user->name }}</p><p><strong>Email:</strong> {{ $user->email }}</p><p><strong>Created At:</strong> {{ $user->created_at }}</p>
</div><div class="card-footer"><a href="{{ route('users.edit', $user) }}" class="btn btn-warning">Edit</a> <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a></div></div>
</div></div>
@endsection