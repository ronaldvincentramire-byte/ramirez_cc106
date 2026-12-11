@extends('layouts.admin')
@section('title', 'Edit Blog')
@section('content')

<div class="mb-4">
  <h2 class="fw-bold mb-1">Edit Blog 📰</h2>
  <p class="text-muted mb-0">Update your blog post</p>
</div>

<div class="card p-4" style="max-width:750px;">
  <form action="/blog/{{ $blog->id ?? $post->id }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label fw-semibold">Blog Title</label>
      <input type="text" name="title" class="form-control" style="border-radius:12px; padding:12px;" value="{{ $blog->title ?? $post->title }}" required>
    </div>
    <div class="mb-4">
      <label class="form-label fw-semibold">Content</label>
      <textarea name="content" rows="6" class="form-control" style="border-radius:12px; padding:12px;" required>{{ $blog->content ?? $post->content ?? '' }}</textarea>
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary" style="border-radius:999px; padding:10px 28px; font-weight:600;">Update Blog</button>
      <a href="/blog" class="btn btn-light" style="border-radius:999px; padding:10px 28px;">Cancel</a>
    </div>
  </form>
</div>

@endsection