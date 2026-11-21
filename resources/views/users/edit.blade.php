@extends('layouts.app')
@section('content')
<h3>Edit User</h3>
<div class="card"><div class="card-body">
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3"><label>Name</label><input type="text" name="name" value="{{ $user->name }}" class="form-control" required></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" value="{{ $user->email }}" class="form-control" required></div>
        <button class="btn btn-warning btn-sm">Update User</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </form>
</div></div>
@endsection