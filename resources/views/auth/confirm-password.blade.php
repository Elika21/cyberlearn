<x-guest-layout>
    <div class="p-8">
        <p class="mb-4 text-sm text-[#64748B]">Ini adalah area aman. Konfirmasi password sebelum melanjutkan.</p>
        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">@csrf
            <div><x-input-label for="password" :value="__('Password')" /><x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" /><x-input-error :messages="$errors->get('password')" class="mt-2" /></div>
            <x-primary-button>{{ __('Confirm') }}</x-primary-button>
        </form>
    </div>
</x-guest-layout>
