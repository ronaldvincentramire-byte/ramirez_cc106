@extends('layouts.app')
@section('content')
<h3 class="mb-3">Add New Post</h3>
<div class="card">
    <div class="card-header">Create Post</div>
    <div class="card-body">
        <form action="/blog" method="POST">
            @csrf
            <label>Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter post title" required>
            <label>Content</label>
            <textarea name="content" class="form-control" rows="5" placeholder="Write your post here..." required></textarea>
            <br>
            <button type="submit" class="btn btn-primary">Save Post</button>
            <a href="/blog" class="btn btn-danger">Cancel</a>
        </form>
    </div>
</div>
@endsection