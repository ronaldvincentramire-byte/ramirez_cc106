<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    // GET /blog - Listahan
    public function index()
    {
        // Gamitin mo muna empty list para hindi mag-error kahit wala ka pang Post model
        $posts = collect([]);
        
        // Kung may Post model ka na, palitan mo yung taas ng ganito:
        // $posts = \App\Models\Post::latest()->get();

        return view('blog.index', compact('posts'));
    }

    // GET /blog/create - Form
    public function create()
    {
        return view('blog.create');
    }

    // POST /blog - Save
    public function store(Request $request)
    {
        return redirect('/blog')->with('success', 'Post created!');
    }

    // GET /blog/{id} - View isa
    public function show(string $id)
    {
        return view('blog.show', ['post' => null]);
    }

    // GET /blog/{id}/edit - Edit form
    public function edit(string $id)
    {
        return view('blog.edit', ['post' => null]);
    }

    // PUT /blog/{id} - Update
    public function update(Request $request, string $id)
    {
        return redirect('/blog')->with('success', 'Post updated!');
    }

    // DELETE /blog/{id} - Delete
    public function destroy(string $id)
    {
        return redirect('/blog')->with('success', 'Post deleted!');
    }
}