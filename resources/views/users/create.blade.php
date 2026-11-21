@extends('layouts.app')
@section('content')
<h3>Add New User</h3>
<div class="card"><div class="card-body">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
        <button class="btn btn-primary btn-sm">Save User</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </form>
</div></div>
@endsection