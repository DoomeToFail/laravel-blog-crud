<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Лента статей</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex justify-between">
                <form method="GET" action="{{ route('posts.index') }}" class="flex">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Поиск..." class="border-gray-300 rounded-md shadow-sm">
                    <button type="submit" class="ml-2 bg-gray-800 text-white px-4 py-2 rounded-md">Искать</button>
                </form>
                @auth
                    <a href="{{ route('posts.create') }}" class="bg-blue-600 text-black px-4 py-2 rounded-md">Написать статью</a>
                @endauth
            </div>

            @foreach($posts as $post)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4 p-6">
                    <div class="flex items-center mb-2">
                         @if($post->user->avatar)
                            <img src="{{ asset('storage/' . $post->user->avatar) }}" class="w-8 h-8 rounded-full mr-2">
                        @endif
                        <span class="font-bold text-gray-700">{{ $post->user->name }}</span>
                        <span class="text-sm text-gray-500 ml-auto">Просмотров: {{ $post->views }}</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">
                        <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:underline">{{ $post->title }}</a>
                    </h3>
                    <p class="text-gray-600">{{ \Illuminate\Support\Str::limit($post->content, 150) }}</p>
                </div>
            @endforeach

            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>