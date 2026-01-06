<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">
                    {{ __('Mes Livres') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">Gérez votre collection de livres</p>
            </div>
            <a href="{{ route('books.create') }}" class="btn-primary-modern">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Ajouter un livre
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="alert-modern alert-success">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Formulaire de recherche et filtres -->
            <div class="section-modern">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Rechercher et filtrer</h3>
                <form method="GET" action="{{ route('books.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Titre ou auteur..." 
                                class="input-modern">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                            <select name="category_id" class="input-modern">
                                <option value="">Toutes</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                            <select name="status" class="input-modern">
                                <option value="">Tous</option>
                                <option value="non_lu" {{ request('status') == 'non_lu' ? 'selected' : '' }}>Non lu</option>
                                <option value="en_cours" {{ request('status') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="lu" {{ request('status') == 'lu' ? 'selected' : '' }}>Lu</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date d'ajout (du)</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="input-modern">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date d'ajout (au)</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="input-modern">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="btn-primary-modern w-full">
                                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Filtrer
                            </button>
                        </div>
                    </div>
                    @if(request()->hasAny(['search', 'category_id', 'status', 'date_from', 'date_to']))
                        <a href="{{ route('books.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                            Réinitialiser les filtres
                        </a>
                    @endif
                </form>
            </div>

            <!-- Liste des livres -->
            @if($books->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($books as $book)
                        <div class="book-card">
                            <a href="{{ route('books.show', $book) }}" class="block">
                                @if($book->cover_image)
                                    <div class="overflow-hidden">
                                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="book-card-image">
                                    </div>
                                @else
                                    <div class="w-full h-64 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                        <span class="text-gray-400 text-6xl">📚</span>
                                    </div>
                                @endif
                            </a>
                            <div class="p-5">
                                <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-2">
                                    <a href="{{ route('books.show', $book) }}" class="hover:text-indigo-600 transition-colors">
                                        {{ $book->title }}
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-600 mb-3">{{ $book->author }}</p>
                                <div class="flex flex-wrap gap-2 mb-4">
                                    @if($book->category)
                                        <span class="badge-modern badge-info">
                                            {{ $book->category->name }}
                                        </span>
                                    @endif
                                    <div class="relative inline-block">
                                        <form method="POST" action="{{ route('books.update-status', $book) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" 
                                                class="badge-modern text-xs cursor-pointer border-0
                                                @if($book->status === 'lu') badge-success
                                                @elseif($book->status === 'en_cours') badge-warning
                                                @else badge-danger
                                                @endif">
                                                <option value="non_lu" {{ $book->status === 'non_lu' ? 'selected' : '' }}>📕 Non lu</option>
                                                <option value="en_cours" {{ $book->status === 'en_cours' ? 'selected' : '' }}>📘 En cours</option>
                                                <option value="lu" {{ $book->status === 'lu' ? 'selected' : '' }}>📗 Lu</option>
                                            </select>
                                        </form>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                                    <a href="{{ route('books.edit', $book) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        Modifier
                                    </a>
                                    <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline" 
                                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $books->links() }}
                </div>
            @else
                <div class="section-modern text-center py-16">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-100 mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <p class="text-gray-500 text-lg mb-4">Aucun livre trouvé.</p>
                    <a href="{{ route('books.create') }}" class="btn-primary-modern inline-block">
                        Ajouter votre premier livre
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
