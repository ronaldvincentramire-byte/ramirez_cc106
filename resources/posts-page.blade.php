<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required|string|min:5|max:150')]
    public string $title = '';

    #[Validate('required|string|min:10')]
    public string $content = '';

    public ?int $editingId = null;

    private function authenticatedUser(): User
    {
        /** @var User $user */
        $user = Auth::user();
        return $user;
    }

    #[Computed]
    public function myPosts(): Collection
    {
        return $this->authenticatedUser()->posts()->latest()->get();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            $post = Post::findOrFail($this->editingId);
            $post->update([
                'title' => $this->title,
                'content' => $this->content,
            ]);
        } else {
            $this->authenticatedUser()->posts()->create([
                'title' => $this->title,
                'content' => $this->content,
            ]);
        }

        $this->reset(['title', 'content', 'editingId']);
        unset($this->myPosts);
        session()->flash('success', 'Post saved!');
    }

    public function edit(int $id): void
    {
        $post = Post::findOrFail($id);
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
        Post::findOrFail($id)->delete();
        unset($this->myPosts);
        session()->flash('success', 'Post deleted!');
    }
};
?>

<div>
    {{-- FORM - Create / Edit --}}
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

                <label>Content</label>
                <textarea wire:model="content" class="form-control" rows="5" placeholder="Write your post here..."></textarea>
                @error('content') <small class="text-danger">{{ $message }}</small> @enderror

                <br>
                <button type="submit" class="btn btn-primary">{{ $editingId ? 'Update Post' : 'Save Post' }}</button>
                @if($editingId)
                    <button type="button" wire:click="cancelEdit" class="btn btn-danger">Cancel</button>
                @endif
            </form>
        </div>
    </div>

    {{-- LIST - My Posts from Database --}}
    <div class="card">
        <div class="card-header">My Posts</div>
        <div class="card-body">
            @forelse($this->myPosts as $post)
                <div style="border-bottom:1px solid #eee; padding:12px 0">
                    <strong>{{ $post->title }}</strong><br>
                    <small>{{ $post->created_at->format('M d, Y h:i A') }}</small>
                    <p>{{ $post->content }}</p>
                    <button wire:click="edit({{ $post->id }})" class="btn btn-warning btn-sm">Edit</button>
                    <button wire:click="delete({{ $post->id }})" onclick="return confirm('Delete this post?')" class="btn btn-danger btn-sm">Delete</button>
                </div>
            @empty
                <p style="text-align:center">No posts found yet. Create your first post above.</p>
            @endforelse
        </div>
    </div>
</div>