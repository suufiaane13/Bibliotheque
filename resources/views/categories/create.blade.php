<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">
                {{ __('Créer une catégorie') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600">Ajoutez une nouvelle catégorie pour organiser vos livres</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="section-modern">
                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf

                    <div class="mb-6">
                        <x-input-label for="name" :value="__('Nom de la catégorie')" class="mb-2 text-lg font-semibold" />
                        <x-text-input id="name" class="input-modern w-full text-lg" type="text" name="name" :value="old('name')" required autofocus placeholder="Ex: Roman, Science, Informatique..." />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        <p class="mt-2 text-sm text-gray-500">Choisissez un nom clair et descriptif pour votre catégorie</p>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200">
                        <a href="{{ route('categories.index') }}" class="btn-secondary-modern">
                            Annuler
                        </a>
                        <button type="submit" class="btn-primary-modern">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Créer la catégorie
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
