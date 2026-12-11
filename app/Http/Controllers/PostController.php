<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        Post::create([
            'title' => $request->title ?? $request->post_title ?? 'Untitled Post',
            'content' => $request->content ?? $request->body ?? $request->description ?? '',
            'user_id' => auth()->id() ?? 1,
        ]);
        return redirect('/posts')->with('success', 'Post created!');
    }

    public function show($id)
    {
        $post = Post::with('user')->findOrFail($id);
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $post->update([
            'title' => $request->title ?? $post->title,
            'content' => $request->content ?? $request->body ?? $post->content,
        ]);
        return redirect('/posts')->with('success', 'Post updated!');
    }

    public function destroy($id)
    {
        Post::findOrFail($id)->delete();
        return redirect('/posts')->with('success', 'Post deleted!');
    }
}