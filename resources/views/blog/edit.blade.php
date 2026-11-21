@extends('layouts.app')
@section('content')
<h3 class="mb-3">Edit Post</h3>
<div class="card">
    <div class="card-header">Edit Post</div>
    <div class="card-body">
        <form action="/blog/1" method="POST">
            @csrf
            @method('PUT')
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $post->title ?? '' }}" required>
            <label>Content</label>
            <textarea name="content" class="form-control" rows="5" required>{{ $post->content ?? '' }}</textarea>
            <br>
            <button type="submit" class="btn btn-primary">Update Post</button>
            <a href="/blog" class="btn btn-danger">Cancel</a>
        </form>
    </div>
</div>
@endsection