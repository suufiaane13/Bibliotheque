<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">
                {{ __('Mon Profil') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600">Gérez vos informations personnelles</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Informations du profil -->
            <div class="section-modern">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Informations du profil</h3>
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Mot de passe -->
            <div class="section-modern">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Modifier le mot de passe</h3>
                @include('profile.partials.update-password-form')
            </div>

            <!-- Supprimer le compte -->
            <div class="section-modern border-red-200">
                <h3 class="text-xl font-bold text-red-900 mb-6">Zone de danger</h3>
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
