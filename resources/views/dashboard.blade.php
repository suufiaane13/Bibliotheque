<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">
                    {{ __('Tableau de bord') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">Bienvenue dans votre bibliothèque personnelle</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Messages de succès/erreur -->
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

            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Total de livres</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $totalBooks }}</p>
                        </div>
                        <div class="p-3 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="stat-card" style="border-left-color: #10b981;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Livres lus</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $booksRead }}</p>
                        </div>
                        <div class="p-3 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl">
                            <span class="text-white text-2xl">📗</span>
                        </div>
                    </div>
                </div>

                <div class="stat-card" style="border-left-color: #f59e0b;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">En cours</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $booksInProgress }}</p>
                        </div>
                        <div class="p-3 bg-gradient-to-br from-amber-500 to-yellow-600 rounded-xl">
                            <span class="text-white text-2xl">📘</span>
                        </div>
                    </div>
                </div>

                <div class="stat-card" style="border-left-color: #ef4444;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Non lus</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $booksNotRead }}</p>
                        </div>
                        <div class="p-3 bg-gradient-to-br from-red-500 to-pink-600 rounded-xl">
                            <span class="text-white text-2xl">📕</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Derniers livres ajoutés -->
            <div class="section-modern">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">Derniers livres ajoutés</h3>
                        <p class="text-sm text-gray-600 mt-1">Vos récentes acquisitions</p>
                    </div>
                    <a href="{{ route('books.index') }}" class="btn-secondary-modern">
                        Voir tous →
                    </a>
                </div>

                @if($recentBooks->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
                        @foreach($recentBooks as $book)
                            <div class="book-card group cursor-pointer" onclick="window.location='{{ route('books.show', $book) }}'">
                                @if($book->cover_image)
                                    <div class="overflow-hidden">
                                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="book-card-image">
                                    </div>
                                @else
                                    <div class="w-full h-64 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                        <span class="text-gray-400 text-6xl">📚</span>
                                    </div>
                                @endif
                                <div class="p-4">
                                    <h4 class="font-bold text-gray-900 truncate mb-1 group-hover:text-indigo-600 transition-colors">{{ $book->title }}</h4>
                                    <p class="text-sm text-gray-600 mb-3">{{ $book->author }}</p>
                                    <div class="flex items-center justify-between">
                                        @if($book->category)
                                            <span class="badge-modern badge-info text-xs">{{ $book->category->name }}</span>
                                        @endif
                                        <span class="badge-modern 
                                            @if($book->status === 'lu') badge-success
                                            @elseif($book->status === 'en_cours') badge-warning
                                            @else badge-danger
                                            @endif">
                                            {{ $book->status_label }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-100 mb-4">
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <p class="text-gray-500 text-lg mb-4">Aucun livre dans votre bibliothèque.</p>
                        <a href="{{ route('books.create') }}" class="btn-primary-modern inline-block">
                            Ajouter votre premier livre
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
