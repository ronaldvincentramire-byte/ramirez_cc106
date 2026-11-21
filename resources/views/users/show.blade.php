@extends('layouts.app')
@section('content')
<h3>View User</h3>
<div class="card"><div class="card-body">
    <p><b>Name:</b> {{ $user->name }}</p>
    <p><b>Email:</b> {{ $user->email }}</p>
    <p><b>Created At:</b> {{ $user->created_at }}</p>
    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Back</a>
    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">Edit</a>
</div></div>
@endsection