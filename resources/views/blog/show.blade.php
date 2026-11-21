@extends('layouts.app')
@section('content')
<h3 class="mb-3">View Post</h3>
<div class="card">
    <div class="card-header">Post Details</div>
    <div class="card-body">
        <h4>{{ $post->title ?? 'Sample Post' }}</h4>
        <p>{{ $post->content ?? 'This is a sample post content.' }}</p>
        <a href="/blog" class="btn btn-primary">Back to List</a>
    </div>
</div>
@endsection