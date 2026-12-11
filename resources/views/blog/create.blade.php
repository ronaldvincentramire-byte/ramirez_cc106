@extends('layouts.admin')
@section('title', 'Create Blog')
@section('content')

<div class="mb-4"><h2 class="fw-bold">Create Blog 📰</h2><p class="text-muted">Write a new blog post</p></div>

<div class="card p-4" style="max-width:750px;">
  <form action="/blog" method="POST">
    @csrf
    <div class="mb-3">
      <label class="form-label fw-semibold">Blog Title</label>
      <input type="text" name="title" class="form-control" style="border-radius:12px; padding:12px;" placeholder="Enter blog title" required>
    </div>
    <div class="mb-4">
      <label class="form-label fw-semibold">Content</label>
      <textarea name="content" rows="6" class="form-control" style="border-radius:12px; padding:12px;" placeholder="Write your blog content here..." required></textarea>
    </div>
    <button class="btn btn-primary" style="border-radius:999px; padding:10px 28px;">Create Blog</button>
    <a href="/blog" class="btn btn-light" style="border-radius:999px; padding:10px 28px;">Cancel</a>
  </form>
</div>

@endsection