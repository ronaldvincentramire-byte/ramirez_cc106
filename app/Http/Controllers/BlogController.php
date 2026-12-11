<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    // LIST
    public function index()
    {
        $blogs = Blog::with('user')->latest()->get();
        return view('blog.index', compact('blogs'));
    }

    // CREATE FORM
    public function create()
    {
        return view('blog.create');
    }

    // SAVE - tatanggapin niya kahit anong name ng form mo
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
        ]);

        Blog::create([
            'title' => $request->title ?? $request->blog_title ?? $request->name ?? 'Untitled Blog',
            'content' => $request->content ?? $request->body ?? $request->description ?? $request->text ?? '',
            'user_id' => auth()->id() ?? 1,
        ]);

        return redirect('/blog')->with('success', 'Blog created!');
    }

    // VIEW
    public function show($id)
    {
        $blog = Blog::with('user')->findOrFail($id);
        return view('blog.show', compact('blog'));
    }

    // EDIT FORM
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('blog.edit', compact('blog'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);
        $blog->update([
            'title' => $request->title ?? $request->blog_title ?? $request->name ?? $blog->title,
            'content' => $request->content ?? $request->body ?? $request->description ?? $request->text ?? $blog->content,
        ]);
        return redirect('/blog')->with('success', 'Blog updated!');
    }

    // DELETE
    public function destroy($id)
    {
        Blog::findOrFail($id)->delete();
        return redirect('/blog')->with('success', 'Blog deleted!');
    }
}