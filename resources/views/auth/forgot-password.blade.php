<x-guest-layout>
    <div class="p-8">
        <p class="mb-4 text-sm text-[#64748B]">Masukkan email untuk menerima tautan reset password.</p>
        <x-auth-session-status class="mb-4" :status="session('status')" />
        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">@csrf
            <div><x-input-label for="email" :value="__('Email')" /><x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus /><x-input-error :messages="$errors->get('email')" class="mt-2" /></div>
            <x-primary-button>{{ __('Email Password Reset Link') }}</x-primary-button>
        </form>
    </div>
</x-guest-layout>
