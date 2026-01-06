<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-900 text-center">Mot de passe oublié</h2>
        <p class="text-center text-gray-600 mt-2">Entrez votre email pour recevoir un lien de réinitialisation</p>
    </div>

    <div class="mb-6 text-sm text-gray-600 bg-blue-50 border border-blue-200 rounded-lg p-4">
        {{ __('Pas de problème ! Indiquez-nous votre adresse email et nous vous enverrons un lien de réinitialisation de mot de passe.') }}
    </div>

    <!-- Session Status -->
    @if(session('status'))
        <div class="alert-modern alert-success mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="mb-2 text-base font-semibold" />
            <x-text-input id="email" class="input-modern" type="email" name="email" :value="old('email')" required autofocus placeholder="votre@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex flex-col gap-4 mt-8">
            <button type="submit" class="btn-primary-modern w-full">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                {{ __('Envoyer le lien de réinitialisation') }}
            </button>

            <div class="text-center">
                <a class="text-sm text-indigo-600 hover:text-indigo-800 font-medium" href="{{ route('login') }}">
                    ← {{ __('Retour à la connexion') }}
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>
