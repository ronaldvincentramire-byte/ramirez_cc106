@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h2 class="font-weight-bold">Welcome back, {{ auth()->user()->name }} 👋</h2>
<p class="text-muted">Here's what's happening in your project today.</p>

<div class="row">
  <div class="col-md-4"><div class="small-box bg-primary p-3 text-white"><h3>{{ $usersCount ?? 0 }}</h3><p>Total Users</p><a href="/users" class="text-white">View Users →</a></div></div>
  <div class="col-md-4"><div class="small-box bg-success p-3 text-white"><h3>{{ $postsCount ?? 0 }}</h3><p>Total Posts</p><a href="/posts" class="text-white">View Posts →</a></div></div>
  <div class="col-md-4"><div class="small-box bg-warning p-3"><h3>{{ $blogsCount ?? 0 }}</h3><p>Total Blogs</p><a href="/blog" class="text-dark">View Blog →</a></div></div>
</div>

<div class="card p-4 mt-3">
  <h5>Quick Actions</h5>
  <a href="/posts/create" class="btn btn-primary">+ New Post</a>
  <a href="/users/create" class="btn btn-success">+ New User</a>
  <a href="/blog/create" class="btn btn-warning">+ New Blog</a>
</div>
@endsection