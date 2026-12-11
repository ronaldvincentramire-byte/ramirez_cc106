@extends('layouts.admin')
@section('title', 'Starter Page')
@section('content')

<h4 class="mb-3">Blog Posts</h4>

<div class="card">
    <div class="card-header"><h3 class="card-title">Create Post</h3></div>
    <div class="card-body">
        <form method="POST" action="/blog">
            @csrf
            <input type="text" name="title" class="form-control mb-2" placeholder="Title" required>
            <textarea name="content" class="form-control mb-2" rows="3" placeholder="Content" required></textarea>
            <button class="btn btn-primary">Post</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Posts List</h3></div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead><tr><th>Title</th><th>Author</th><th>Content</th><th></th></tr></thead>
            <tbody>
                @forelse($posts as $post)
                <tr>
                    <td><strong>{{ $post->title }}</strong></td>
                    <td>{{ $post->user->name ?? '' }}</td>
                    <td>{{ $post->content }}</td>
                    <td>
                        @if($post->user_id == auth()->id())
                        <form method="POST" action="/blog/{{ $post->id }}">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-3">No posts yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection