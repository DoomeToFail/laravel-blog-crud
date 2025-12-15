<div class="mb-4 pl-4 border-l-2 border-gray-200">
    <div class="flex items-center">
        @if($comment->user->avatar)
            <img src="{{ asset('storage/' . $comment->user->avatar) }}" class="w-6 h-6 rounded-full mr-2">
        @endif
        <strong class="text-sm">{{ $comment->user->name }}</strong>
        <span class="text-xs text-gray-500 ml-2">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
    </div>
    
    <p class="mt-1 text-gray-800">{{ $comment->content }}</p>

    @auth
        <div x-data="{ open: false }" class="mt-2">
            <button @click="open = !open" class="text-blue-500 text-xs hover:underline">Ответить</button>
            
            <form x-show="open" action="{{ route('comments.store') }}" method="POST" class="mt-2">
                @csrf
                <input type="hidden" name="post_id" value="{{ $comment->post_id }}">
                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                <input type="text" name="content" placeholder="Ваш ответ..." class="w-full text-sm border-gray-300 rounded-md">
                <button class="mt-1 bg-gray-200 text-xs px-2 py-1 rounded">Отправить</button>
            </form>
        </div>
    @endauth

    @if($comment->replies->count())
        <div class="mt-3">
            @foreach($comment->replies as $reply)
                @include('posts.partials.comment', ['comment' => $reply])
            @endforeach
        </div>
    @endif
</div>