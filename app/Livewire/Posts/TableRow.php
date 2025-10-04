<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class TableRow extends Component
{
    public $post;

    public function mount(Post $post)
    {
        $this->post = $post;
    }

    public function archive($id)
    {
        $post = Post::findOrFail($id);
        $post->update(['is_archived' => true]);
        $this->dispatch('postUpdated');
    }

    public function unarchive($id)
    {
        $post = Post::findOrFail($id);
        $post->update(['is_archived' => false]);
        $this->dispatch('postUpdated');
    }

    public function render()
    {
        return view('livewire.posts.table-row');
    }
}
