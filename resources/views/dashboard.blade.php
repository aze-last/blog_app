<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">For You</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <a href="{{ route('posts.create') }}" class="inline-block rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
                Create Post
            </a>

            @forelse($posts as $post)
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="font-bold text-lg">{{ $post->title }}</h3>
                    <p class="mt-2 text-gray-700">{{ $post->content }}</p>
                </div>
            @empty
                <div class="bg-white p-4 rounded shadow text-gray-600">No posts yet.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
