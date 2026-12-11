@extends('layouts.app')
@section('content')
<div class="container"><div class="col-md-8 mx-auto"><div class="card"><div class="card-body">
<h3>{{ $post->title }}</h3><p>{{ $post->content }}</p><small>{{ $post->created_at }} — {{ $post->user?->name }}</small><br><br>
<a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit</a> <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
</div></div></div></div>
@endsection@extends('layouts.app')
@section('title', 'Starter Page')
@section('content')
<div class="row"><div class="col-md-8"><h4 class="mb-3">Posts</h4><div class="card card-info"><div class="card-header"><h3 class="card-title">{{ $post->title }}</h3></div><div class="card-body"><p>{{ $post->content }}</p><small>{{ $post->created_at }} — {{ $post->user?->name }}</small></div><div class="card-footer"><a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit</a> <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a></div></div></div></div>
@endsection