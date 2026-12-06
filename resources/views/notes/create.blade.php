<x-layout title="Create Note">
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">
            Create a New Note
        </h1>

        <form action="{{ route('notes.store') }}" method="POST"
              class="space-y-5 border border-gray-300 rounded-lg p-6">
            @csrf

            <div>
                <label for="description" class="block mb-2">
                    Description
                </label>

                <textarea
                    name="description"
                    id="description"
                    rows="5"
                    placeholder="Write your note here..."
                    class="textarea textarea-bordered w-full"
                    required
                >{{ old('description') }}</textarea>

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
                    <option value="pending" {{ old('state', 'pending') === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="completed" {{ old('state') === 'completed' ? 'selected' : '' }}>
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
                    Save Note
                </button>
            </div>
        </form>
    </div>
</x-layout>