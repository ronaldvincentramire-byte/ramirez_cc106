@extends('layouts.admin')
@section('title', 'View Blog')
@section('content')

@php
  // Kahit $blog o $post pa yung ipasa ni Controller, kukunin niya
  $item = $blog ?? $post ?? null;
@endphp

@if(!$item)
  <div class="alert alert-danger">Blog not found.</div>
  <a href="/blog" class="btn btn-primary">Back to Blog</a>
@else
  <div class="mb-4">
    <a href="/blog" class="text-muted" style="text-decoration:none;">← Back to Blog</a>
    <h2 class="fw-bold mt-2">{{ $item->title ?? $item->blog_title ?? 'Blog' }}</h2>
    <p class="text-muted">By {{ $item->user->name ?? 'Ronald Vincent Ramirez' }} • {{ $item->created_at }}</p>
  </div>

  <div class="card p-4" style="max-width:800px;">
    <p style="font-size:17px; line-height:1.8;">{{ $item->content ?? $item->body ?? $item->description ?? 'No content.' }}</p>
    <div class="mt-4 d-flex gap-2">
      <a href="/blog/{{ $item->id }}/edit" class="btn btn-warning" style="border-radius:999px; padding:8px 24px;">Edit Blog</a>
      <form action="/blog/{{ $item->id }}" method="POST" onsubmit="return confirm('Delete this blog?')">@csrf @method('DELETE')<button class="btn btn-danger" style="border-radius:999px; padding:8px 24px;">Delete</button></form>
    </div>
  </div>
@endif

@endsection