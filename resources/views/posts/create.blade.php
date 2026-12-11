@extends('layouts.admin')
@section('title', 'Create Post')
@section('content')

<div class="mb-4">
  <h2 class="fw-bold mb-1">Create Post 📝</h2>
  <p class="text-muted mb-0">Write a new post</p>
</div>

<div class="card p-4" style="max-width:750px;">
  <form action="/posts" method="POST">
    @csrf
    <div class="mb-3">
      <label class="form-label fw-semibold">Post Title</label>
      <input type="text" name="title" class="form-control" style="border-radius:12px; padding:12px;" placeholder="Enter post title" required>
    </div>
    <div class="mb-4">
      <label class="form-label fw-semibold">Content</label>
      <textarea name="content" rows="6" class="form-control" style="border-radius:12px; padding:12px;" placeholder="Write your post content here..." required></textarea>
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary" style="border-radius:999px; padding:10px 28px; font-weight:600;">Create Post</button>
      <a href="/posts" class="btn btn-light" style="border-radius:999px; padding:10px 28px;">Cancel</a>
    </div>
  </form>
</div>

@endsection