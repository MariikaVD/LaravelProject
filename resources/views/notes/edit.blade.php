<x-layout title="Edit Note">
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">
            Edit Note #{{ $note->id }}
        </h1>

        <form action="{{ route('notes.update', $note) }}" method="POST"
              class="space-y-5 border border-gray-300 rounded-lg p-6">
            @csrf
            @method('PUT')

            <div>
                <label for="description" class="block mb-2">
                    Description
                </label>

                <textarea
                    name="description"
                    id="description"
                    rows="5"
                    class="textarea textarea-bordered w-full"
                    required
                >{{ old('description', $note->description) }}</textarea>

                @error('description')
                    <p class="text-error text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="state" class="block mb-2">
                    Status
                </label>

                <select name="state" id="state"
                        class="select select-bordered w-full">
                    <option value="pending" {{ old('state', $note->state) === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="completed" {{ old('state', $note->state) === 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>
                </select>

                @error('state')
                    <p class="text-error text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4 pt-2">
                <a href="{{ route('notes.index') }}"
                   class="border border-gray-300 rounded-md px-4 py-2">
                    Cancel
                </a>

                <button type="submit"
                        class="border border-gray-800 rounded-md px-4 py-2">
                    Update Note
                </button>
            </div>
        </form>
    </div>
</x-layout>