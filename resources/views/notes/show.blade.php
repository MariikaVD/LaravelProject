<x-layout title="View Note">
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">
            Note #{{ $note->id }}
        </h1>

        <div class="border border-gray-300 rounded-lg p-6">
            <h2 class="font-semibold mb-2">Description</h2>

        <p class="whitespace-pre-line mb-6">{{ trim($note->description) }}</p>

            <p class="mb-6">
                <strong>Status:</strong>
                {{ $note->state === 'completed' ? 'Completed' : 'Pending' }}
            </p>

            <div class="flex gap-4">
                <a href="{{ route('notes.index') }}"
                   class="border border-gray-300 rounded-md px-4 py-2">
                    Back to Notes
                </a>

                @can('update', $note)
                    <a href="{{ route('notes.edit', $note) }}"
                       class="border border-gray-800 rounded-md px-4 py-2">
                        Edit Note
                    </a>
                @endcan
            </div>
        </div>
    </div>
</x-layout>