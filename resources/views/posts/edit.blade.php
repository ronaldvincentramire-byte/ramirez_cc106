@extends('layouts.app')
@section('title', 'Starter Page')
@section('content')
<div class="row"><div class="col-md-6"><h4 class="mb-3">Posts</h4><div class="card card-warning"><div class="card-header"><h3 class="card-title">Edit Post</h3></div>
<form method="POST" action="{{ route('posts.update', $post) }}">@csrf @method('PUT')<div class="card-body">
<div class="mb-3"><label>Title</label><input name="title" value="{{ $post->title }}" class="form-control" required></div>
<div class="mb-3"><label>Content</label><textarea name="content" rows="5" class="form-control" required>{{ $post->content }}</textarea></div>
</div><div class="card-footer"><button class="btn btn-warning">Update</button> <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a></div></form></div></div></div>
@endsection