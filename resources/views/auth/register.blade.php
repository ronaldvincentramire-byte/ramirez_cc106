@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><b>Register</b></div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <form method="POST" action="/register">
                    @csrf
                    <label>Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    <label class="mt-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    <label class="mt-2">Password</label>
                    <input type="password" name="password" class="form-control" required>
                    <label class="mt-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                    <button type="submit" class="btn btn-primary w-100 mt-3">Register</button>
                </form>
                <p class="text-center mt-3">Already have an account? <a href="/login">Login here</a></p>
            </div>
        </div>
    </div>
</div>
@endsection