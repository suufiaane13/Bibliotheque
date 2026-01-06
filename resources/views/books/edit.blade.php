<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">
                {{ __('Modifier le livre') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600">Modifiez les informations du livre</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="section-modern">
                <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Titre -->
                        <div class="md:col-span-2">
                            <x-input-label for="title" :value="__('Titre')" class="mb-2" />
                            <x-text-input id="title" class="input-modern w-full" type="text" name="title" :value="old('title', $book->title)" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Auteur -->
                        <div class="md:col-span-2">
                            <x-input-label for="author" :value="__('Auteur')" class="mb-2" />
                            <x-text-input id="author" class="input-modern w-full" type="text" name="author" :value="old('author', $book->author)" required />
                            <x-input-error :messages="$errors->get('author')" class="mt-2" />
                        </div>

                        <!-- Catégorie -->
                        <div>
                            <x-input-label for="category_id" :value="__('Catégorie')" class="mb-2" />
                            <select id="category_id" name="category_id" class="input-modern w-full">
                                <option value="">Aucune catégorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>

                        <!-- Statut -->
                        <div>
                            <x-input-label for="status" :value="__('Statut de lecture')" class="mb-2" />
                            <select id="status" name="status" class="input-modern w-full" required>
                                <option value="non_lu" {{ old('status', $book->status) == 'non_lu' ? 'selected' : '' }}>📕 Non lu</option>
                                <option value="en_cours" {{ old('status', $book->status) == 'en_cours' ? 'selected' : '' }}>📘 En cours</option>
                                <option value="lu" {{ old('status', $book->status) == 'lu' ? 'selected' : '' }}>📗 Lu</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <!-- Date de publication -->
                        <div>
                            <x-input-label for="publication_date" :value="__('Date de publication')" class="mb-2" />
                            <x-text-input id="publication_date" class="input-modern w-full" type="date" name="publication_date" :value="old('publication_date', $book->publication_date?->format('Y-m-d'))" />
                            <x-input-error :messages="$errors->get('publication_date')" class="mt-2" />
                        </div>

                        <!-- Image de couverture actuelle -->
                        @if($book->cover_image)
                            <div class="md:col-span-2">
                                <x-input-label :value="__('Image actuelle')" class="mb-2" />
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="h-48 w-auto rounded-lg shadow-md">
                                </div>
                            </div>
                        @endif

                        <!-- Nouvelle image de couverture -->
                        <div class="md:col-span-2">
                            <x-input-label for="cover_image" :value="__('Nouvelle image de couverture')" class="mb-2" />
                            
                            <!-- Aperçu de la nouvelle image -->
                            <div id="new-image-preview" class="hidden mb-4">
                                <div class="relative inline-block">
                                    <img id="new-preview-img" src="" alt="Aperçu" class="h-48 w-auto rounded-lg shadow-md border-2 border-indigo-200">
                                    <button type="button" onclick="removeNewImagePreview()" class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                                <p class="text-sm text-green-600 mt-2 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Nouvelle image sélectionnée
                                </p>
                            </div>

                            <div id="new-upload-area" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-indigo-400 transition-colors">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="cover_image" class="relative cursor-pointer rounded-md font-medium text-indigo-600 hover:text-indigo-500">
                                            <span>Télécharger une nouvelle image</span>
                                            <input id="cover_image" name="cover_image" type="file" accept="image/*" class="sr-only" onchange="previewNewImage(this)">
                                        </label>
                                        <p class="pl-1">ou glissez-déposez</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF jusqu'à 2MB</p>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <x-input-label for="description" :value="__('Description')" class="mb-2" />
                            <textarea id="description" name="description" rows="5" class="input-modern w-full resize-none">{{ old('description', $book->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('books.show', $book) }}" class="btn-secondary-modern">
                            Annuler
                        </a>
                        <button type="submit" class="btn-primary-modern">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewNewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('new-preview-img').src = e.target.result;
                    document.getElementById('new-image-preview').classList.remove('hidden');
                    document.getElementById('new-upload-area').classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeNewImagePreview() {
            document.getElementById('cover_image').value = '';
            document.getElementById('new-image-preview').classList.add('hidden');
            document.getElementById('new-upload-area').classList.remove('hidden');
            document.getElementById('new-preview-img').src = '';
        }
    </script>
</x-app-layout>
