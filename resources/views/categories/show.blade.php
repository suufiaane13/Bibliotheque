<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catégorie: ') }} {{ $category->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $category->name }}</h3>
                    <p class="text-gray-600 mb-4">
                        {{ $category->books()->count() }} {{ $category->books()->count() == 1 ? 'livre' : 'livres' }} dans cette catégorie
                    </p>
                    <div class="flex space-x-4">
                        <a href="{{ route('categories.edit', $category) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            Modifier
                        </a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline"
                            onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                                Supprimer
                            </button>
                        </form>
                        <a href="{{ route('categories.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                            Retour à la liste
                        </a>
                    </div>
                </div>
            </div>

            @if($category->books()->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Livres dans cette catégorie</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($category->books as $book)
                                <div class="border rounded-lg p-4">
                                    <h5 class="font-semibold text-gray-900">
                                        <a href="{{ route('books.show', $book) }}" class="hover:text-blue-600">
                                            {{ $book->title }}
                                        </a>
                                    </h5>
                                    <p class="text-sm text-gray-600">{{ $book->author }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

