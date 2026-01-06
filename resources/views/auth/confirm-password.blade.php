<x-guest-layout>
    <div class="mb-6">
        <div class="flex justify-center mb-4">
            <div class="p-4 bg-yellow-100 rounded-full">
                <svg class="w-12 h-12 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
        </div>
        <h2 class="text-3xl font-bold text-gray-900 text-center">Confirmer le mot de passe</h2>
        <p class="text-center text-gray-600 mt-2">Zone sécurisée de l'application</p>
    </div>

    <div class="mb-6 text-sm text-gray-700 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        {{ __('Il s\'agit d\'une zone sécurisée de l\'application. Veuillez confirmer votre mot de passe avant de continuer.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Mot de passe')" class="mb-2 text-base font-semibold" />
            <x-text-input id="password" class="input-modern" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-8">
            <button type="submit" class="btn-primary-modern">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ __('Confirmer') }}
            </button>
        </div>
    </form>
</x-guest-layout>
