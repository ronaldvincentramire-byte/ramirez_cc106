<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $myPosts = Post::latest()->get();
        $communityPosts = collect([]);
        return view('posts-page', compact('myPosts', 'communityPosts'));
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|min:3', 'content' => 'required|min:5']);
        Post::create([
            'title' => $request->title,
            'content' => $request->content,
        ]);
        return redirect('/posts');
    }

    public function update(Request $request, Post $post)
    {
        $request->validate(['title' => 'required|min:3', 'content' => 'required|min:5']);
        $post->update(['title' => $request->title, 'content' => $request->content]);
        return redirect('/posts');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect('/posts');
    }
}