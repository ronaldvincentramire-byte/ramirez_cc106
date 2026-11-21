@extends('layouts.app')
@section('content')
    <h3 class="mb-3">Community Posts</h3>
    <div class="card">
        <div class="card-body">
            @forelse($posts as $post)
                <div style="border-bottom:1px solid #eee; padding:12px 0">
                    <strong>{{ $post->title }}</strong><br>
                    <small>By {{ $post->user->name ?? 'Unknown' }} • {{ $post->created_at->format('M d, Y h:i A') }}</small>
                    <p>{{ $post->content }}</p>
                </div>
            @empty
                <p style="text-align:center">No community posts yet.</p>
            @endforelse
        </div>
    </div>
@endsection