<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Table extends Component
{
    public $showArchived = false;

    protected $listeners = [
        'postUpdated' => '$refresh'
    ];

    public function toggleArchived()
    {
        $this->showArchived = !$this->showArchived;
    }

    public function render()
    {
        $posts = $this->showArchived
            ? Post::where('is_archived', true)->get()
            : Post::where('is_archived', false)->get();

        return view('livewire.posts.table', [
            'posts' => $posts,
        ]);
    }
}