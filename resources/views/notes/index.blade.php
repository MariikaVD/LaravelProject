<x-layout title="My Notes">
    <div class="py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">My Notes</h1>

            @can('create', App\Models\Note::class)
                <a href="{{ route('notes.create') }}"
                   class="border border-gray-800 rounded-md px-4 py-2">
                    Create new note
                </a>
            @endcan
        </div>

        @if (session('success'))
            <p class="border border-gray-300 rounded-md p-3 mb-5">
                {{ session('success') }}
            </p>
        @endif

        @if ($notes->isEmpty())
            <p>No notes yet.</p>
        @else
            <div class="space-y-4">
                @foreach ($notes as $note)
                    <div class="border border-gray-300 rounded-lg p-5">
                        <h2 class="font-semibold text-lg mb-3">
                            Note #{{ $note->id }}
                        </h2>
                        
                        <p class="whitespace-pre-line mb-3">{{ trim($note->description) }}</p>

                        <p class="mb-4">
                            <strong>Status:</strong>
                            {{ $note->state === 'completed' ? 'Completed' : 'Pending' }}
                        </p>

                        <div class="flex flex-wrap gap-3">
                            @can('view', $note)
                                <a href="{{ route('notes.show', $note) }}"
                                   class="border border-gray-300 rounded-md px-3 py-1">
                                    View
                                </a>
                            @endcan

                            @can('update', $note)
                                <a href="{{ route('notes.edit', $note) }}"
                                   class="border border-gray-300 rounded-md px-3 py-1">
                                    Edit
                                </a>
                            @endcan

                            @can('delete', $note)
                                <form action="{{ route('notes.destroy', $note) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="border border-gray-300 rounded-md px-3 py-1"
                                            onclick="return confirm('Delete this note?')">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>
