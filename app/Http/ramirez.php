<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Posts extends Component
{
    public $title = '';
    public $content = '';
    public $editingId = null;

    #[Computed]
    public function myPosts()
    {
        return Post::where('user_id', Auth::id() ?? 1)->latest()->get();
    }

    #[Computed]
    public function communityPosts()
    {
        return Post::where('user_id', '!=', Auth::id() ?? 1)->latest()->get();
    }

    public function save()
    {
        $this->validate(['title' => 'required|min:3', 'content' => 'required|min:5']);

        if ($this->editingId) {
            Post::find($this->editingId)->update(['title' => $this->title, 'content' => $this->content]);
            $this->editingId = null;
        } else {
            Post::create(['title' => $this->title, 'content' => $this->content, 'user_id' => Auth::id() ?? 1]);
        }

        $this->reset(['title', 'content']);
    }

    public function edit($id)
    {
        $post = Post::find($id);
        $this->editingId = $post->id;
        $this->title = $post->title;
        $this->content = $post->content;
    }

    public function cancelEdit()
    {
        $this->editingId = null;
        $this->reset(['title', 'content']);
    }

    public function delete($id)
    {
        Post::find($id)->delete();
    }

    public function render()
    {
        return view('livewire.posts');
    }
}