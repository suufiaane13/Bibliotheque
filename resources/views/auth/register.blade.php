<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-900 text-center">Inscription</h2>
        <p class="text-center text-gray-600 mt-2">Créez votre compte pour gérer votre bibliothèque</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nom')" class="mb-2 text-base font-semibold" />
            <x-text-input id="name" class="input-modern" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Votre nom" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="mb-2 text-base font-semibold" />
            <x-text-input id="email" class="input-modern" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="votre@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Mot de passe')" class="mb-2 text-base font-semibold" />
            <x-text-input id="password" class="input-modern" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            <p class="mt-1 text-xs text-gray-500">Minimum 8 caractères</p>
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" class="mb-2 text-base font-semibold" />
            <x-text-input id="password_confirmation" class="input-modern" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-col gap-4 mt-8">
            <button type="submit" class="btn-primary-modern w-full">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
                {{ __('Créer mon compte') }}
            </button>

            <div class="text-center">
                <span class="text-sm text-gray-600">Déjà un compte ?</span>
                <a class="text-sm text-indigo-600 hover:text-indigo-800 font-medium ml-1" href="{{ route('login') }}">
                    {{ __('Se connecter') }}
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>
