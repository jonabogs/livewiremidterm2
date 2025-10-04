@php
    use Illuminate\Support\Str;
@endphp

<tr class="{{ $post->is_archived ? 'bg-gray-200' : '' }}">
    <td>{{ $post->title }}</td>
    <td>{{ Str::limit($post->content, 20) }}</td>
    <td>
        @if(!$post->is_archived)
            <button wire:click="archive({{ $post->id }})"
                class="bg-red-500 text-white px-2 py-1 rounded">
                Archive
            </button>
        @else
            <button wire:click="unarchive({{ $post->id }})"
                class="bg-green-500 text-white px-2 py-1 rounded">
                Undo
            </button>
        @endif
    </td>
</tr>