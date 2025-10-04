<div>
    <h2 class="text-xl font-bold mb-4">Posts</h2>

    <button wire:click="toggleArchived"
        class="mb-3 px-4 py-2 bg-blue-500 text-white rounded">
        {{ $showArchived ? 'Show Active Posts' : 'Show Archived Posts' }}
    </button>

    <table class="table-auto w-full border">
        <thead>
            <tr>
                <th>Title</th>
                <th>Content</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
                @livewire('posts.table-row', ['post' => $post], key($post->id))
            @endforeach
        </tbody>
    </table>
</div>
