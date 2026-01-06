<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">
                {{ __('Détails du livre') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600">Informations complètes sur le livre</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="alert-modern alert-success mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <div class="section-modern">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Image de couverture -->
                    <div class="lg:col-span-1">
                        @if($book->cover_image)
                            <div class="rounded-xl overflow-hidden shadow-xl">
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-auto">
                            </div>
                        @else
                            <div class="w-full h-96 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center shadow-xl">
                                <span class="text-gray-400 text-8xl">📚</span>
                            </div>
                        @endif
                    </div>

                    <!-- Informations du livre -->
                    <div class="lg:col-span-2">
                        <h1 class="text-4xl font-bold text-gray-900 mb-3">{{ $book->title }}</h1>
                        <p class="text-xl text-gray-600 mb-6">par <span class="font-semibold">{{ $book->author }}</span></p>

                        <div class="flex flex-wrap gap-3 mb-6 items-center">
                            @if($book->category)
                                <span class="badge-modern badge-info text-sm px-4 py-2">
                                    {{ $book->category->name }}
                                </span>
                            @endif
                            <div class="relative inline-block">
                                <form method="POST" action="{{ route('books.update-status', $book) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" 
                                        class="badge-modern text-sm px-4 py-2 cursor-pointer border-0 font-semibold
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

                        <div class="space-y-4 mb-8">
                            @if($book->publication_date)
                                <div class="flex items-center text-gray-700">
                                    <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span class="font-medium">Date de publication:</span>
                                    <span class="ml-2">{{ $book->publication_date->format('d/m/Y') }}</span>
                                </div>
                            @endif

                            <div class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="font-medium">Ajouté le:</span>
                                <span class="ml-2">{{ $book->created_at->format('d/m/Y') }}</span>
                            </div>
                        </div>

                        @if($book->description)
                            <div class="mb-8">
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Description</h3>
                                <div class="prose max-w-none">
                                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $book->description }}</p>
                                </div>
                            </div>
                        @endif

                        <div class="flex flex-wrap gap-4 pt-6 border-t border-gray-200">
                            <a href="{{ route('books.edit', $book) }}" class="btn-primary-modern">
                                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Modifier
                            </a>
                            <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline"
                                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-secondary-modern text-red-600 border-red-300 hover:bg-red-50">
                                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                            <a href="{{ route('books.index') }}" class="btn-secondary-modern">
                                Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
