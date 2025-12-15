<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm rounded-lg mb-6">
            <h1 class="text-3xl font-bold mb-4">{{ $post->title }}</h1>
            <div class="text-gray-600 mb-6 whitespace-pre-wrap">{{ $post->content }}</div>
            
            @if(Auth::id() === $post->user_id)
                <form action="{{ route('posts.destroy', $post) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:text-red-900">Удалить статью</button>
                </form>
            @endif
        </div>

        <div class="bg-white p-6 shadow-sm rounded-lg">
            <h3 class="text-xl font-bold mb-4">Комментарии</h3>
            
            @auth
                <form action="{{ route('comments.store') }}" method="POST" class="mb-8">
                    @csrf
                    <input type="hidden" name="post_id" value="{{ $post->id }}">
                    <textarea name="content" placeholder="Написать комментарий..." class="w-full border-gray-300 rounded-md shadow-sm mb-2"></textarea>
                    <button class="bg-transparent border-2 border-black text-black px-4 py-1 rounded-md text-sm" style="border: 2px solid black">Отправить</button>
                </form>
            @endauth

            @foreach($post->comments as $comment)
                @include('posts.partials.comment', ['comment' => $comment])
            @endforeach
        </div>
    </div>
</x-app-layout>