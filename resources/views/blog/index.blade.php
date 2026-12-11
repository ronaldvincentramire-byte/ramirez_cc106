@extends('layouts.admin')
@section('title', 'Blog')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h2 class="fw-bold mb-0">Blog 📰</h2><p class="text-muted mb-0">My blog posts</p></div>
  <a href="/blog/create" class="btn btn-primary" style="border-radius:999px; padding:10px 24px;">+ Create Blog</a>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

@if($blogs->count() == 0)
  <div class="card p-5 text-center text-muted">No blog posts yet. Click Create Blog.</div>
@else
  <div class="row">
    @foreach($blogs as $blog)
    <div class="col-md-4 mb-3">
      <div class="card p-4 h-100">
        <h5 class="fw-bold">{{ $blog->title }}</h5>
        <p class="text-muted small">By {{ $blog->user->name ?? 'Ronald Vincent Ramirez' }} • {{ $blog->created_at }}</p>
        <p>{{ \Illuminate\Support\Str::limit($blog->content, 120) }}</p>
        <div class="d-flex gap-2 mt-auto">
          <a href="/blog/{{ $blog->id }}" class="btn btn-sm btn-info text-white" style="border-radius:999px;">View</a>
          <a href="/blog/{{ $blog->id }}/edit" class="btn btn-sm btn-warning" style="border-radius:999px;">Edit</a>
          <form action="/blog/{{ $blog->id }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" style="border-radius:999px;">Delete</button></form>
        </div>
      </div>
    </div>
    @endforeach
  </div>
@endif

@endsection