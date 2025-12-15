<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <h2 class="text-2xl font-bold mb-4">Новая статья</h2>
            <form action="{{ route('posts.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700">Заголовок</label>
                    <input type="text" name="title" required class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Текст статьи</label>
                    <textarea name="content" rows="6" required class="w-full border-gray-300 rounded-md shadow-sm"></textarea>
                </div>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md">Опубликовать</button>
            </form>
        </div>
    </div>
</x-app-layout>