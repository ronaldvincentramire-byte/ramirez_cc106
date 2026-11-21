@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">User Management</h3>
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">Add New User</a>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title">Users List</h3></div>
    <div class="card-body">
        <table class="table table-striped">
            <thead><tr><th>Name</th><th>Email</th><th>Created At</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->created_at }}</td>
                    <td>
                        <a href="{{ route('users.show', $user) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this user?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center">No users found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection