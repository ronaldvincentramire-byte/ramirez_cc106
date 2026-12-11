@extends('layouts.admin')
@section('title', 'Posts')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div><h3 class="font-weight-bold mb-0">Posts</h3><p class="text-muted">Manage all published posts</p></div>
  <a href="/posts/create" class="btn btn-primary">+ Create Post</a>
</div>

@forelse($posts as $post)
<div class="card p-4 mb-3">
  <span class="badge badge-primary" style="width:fit-content;">{{ $post->created_at->format('M d, Y') }}</span>
  <h4 class="mt-2 font-weight-bold">{{ $post->title }}</h4>
  <p class="text-muted">{{ Str::limit($post->body, 120) }}</p>
  <small>By {{ $post->user->name ?? 'Unknown' }}</small>
  <div class="mt-2">
    <a href="/posts/{{ $post->id }}" class="btn btn-info btn-sm">View</a>
    <a href="/posts/{{ $post->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
    <form action="/posts/{{ $post->id }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
  </div>
</div>
@empty
<div class="card p-5 text-center"><h5>No posts yet</h5><p>Click Create Post to add your first real post.</p></div>
@endforelse
@endsection