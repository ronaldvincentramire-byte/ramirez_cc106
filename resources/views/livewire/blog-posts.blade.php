<?php

use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required|string|min:5|max:150')]
    public string $title = '';

    #[Validate('required|string|min:10|max:5000')]
    public string $content = '';

    public ?int $editingId = null;

    #[Computed]
    public function myPosts(): Collection
    {
        return Post::with('user')->where('user_id', Auth::id())->latest()->get();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            $post = Post::where('user_id', Auth::id())->findOrFail($this->editingId);
            $post->update(['title' => $this->title, 'content' => $this->content]);
            session()->flash('success', 'Post updated successfully!');
        } else {
            Post::create([
                'user_id' => Auth::id(),
                'title' => $this->title,
                'content' => $this->content,
            ]);
            session()->flash('success', 'Post created successfully!');
        }

        $this->reset(['title', 'content', 'editingId']);
        unset($this->myPosts);
    }

    public function edit(int $id): void
    {
        $post = Post::where('user_id', Auth::id())->findOrFail($id);
        $this->editingId = $post->id;
        $this->title = $post->title;
        $this->content = $post->content;
    }

    public function cancelEdit(): void
    {
        $this->reset(['title', 'content', 'editingId']);
    }

    public function delete(int $id): void
    {
        Post::where('user_id', Auth::id())->findOrFail($id)->delete();
        unset($this->myPosts);
        session()->flash('success', 'Post deleted successfully!');
    }
};
?>

<div>
    <div class="card mb-4">
        <div class="card-header">{{ $editingId ? 'Edit Post' : 'Add New Post' }}</div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <form wire:submit="save">
                <label>Title</label>
                <input type="text" wire:model="title" class="form-control" placeholder="Enter post title">
                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                <label class="mt-2">Content</label>
                <textarea wire:model="content" class="form-control" rows="5" placeholder="Write your post here..."></textarea>
                @error('content') <small class="text-danger">{{ $message }}</small> @enderror
                <br>
                <button type="submit" class="btn btn-primary">{{ $editingId ? 'Update Post' : 'Save Post' }}</button>
                @if($editingId)
                    <button type="button" wire:click="cancelEdit" class="btn btn-secondary">Cancel</button>
                @endif
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">My Posts</div>
        <div class="card-body">
            @forelse($this->myPosts as $post)
                <div style="border-bottom:1px solid #eee; padding:12px 0">
                    <strong>{{ $post->title }}</strong><br>
                    <small>By {{ $post->user->name ?? 'You' }} • {{ $post->created_at->format('M d, Y h:i A') }}</small>
                    <p>{{ $post->content }}</p>
                    <button wire:click="edit({{ $post->id }})" class="btn btn-warning btn-sm">Edit</button>
                    <button wire:click="delete({{ $post->id }})" onclick="return confirm('Delete this post?')" class="btn btn-danger btn-sm">Delete</button>
                </div>
            @empty
                <p style="text-align:center">No posts yet. Create your first post above.</p>
            @endforelse
        </div>
    </div>
</div>