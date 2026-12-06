<x-layout title="Home">
    <div class="max-w-2xl mx-auto py-8">
        <div class="border border-gray-300 rounded-lg p-8 text-center">
            @if(isset($name))
                <h1 class="text-2xl font-bold mb-3">Hello!</h1>
            @else
                <h1 class="text-2xl font-bold mb-3">
                    Welcome to my site!
                </h1>
            @endif

            <p class="mb-6">
                This is my Laravel website.
            </p>

            <a href="{{ url('/about') }}"
               class="border border-gray-300 rounded-md px-4 py-2">
                About Me
            </a>
        </div>
    </div>
</x-layout>