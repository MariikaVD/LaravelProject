<x-layout title="About">
    <div class="max-w-2xl mx-auto py-8">
        <div class="border border-gray-300 rounded-lg p-6 text-center">
            <h1 class="text-2xl font-bold mb-4">
                About My Laravel Site
            </h1>

            <p class="mb-4">
                Welcome to my website!
            </p>

            <h2 class="text-xl font-semibold mb-3">
                My Project
            </h2>

            <p class="mb-6">
                This website was created using the Laravel framework.
                Users can register, log in and manage their personal notes.
            </p>

            <div class="flex justify-center gap-4">
                <a href="{{ route('notes.index') }}"
                   class="border border-gray-300 rounded-md px-4 py-2">
                    Explore Notes
                </a>

                <a href="/"
                   class="border border-gray-300 rounded-md px-4 py-2">
                    Back Home
                </a>
            </div>
        </div>
    </div>
</x-layout>