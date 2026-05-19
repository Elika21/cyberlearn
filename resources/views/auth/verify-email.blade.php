<x-guest-layout>
    <div class="p-8">
        <p class="mb-4 text-sm text-[#64748B]">Terima kasih sudah mendaftar. Verifikasi email kamu sebelum melanjutkan.</p>
        @if (session('status') == 'verification-link-sent')<div class="mb-4 font-medium text-sm text-[#0F766E]">Tautan verifikasi baru telah dikirim ke email kamu.</div>@endif
        <div class="mt-4 flex items-center justify-between">
            <form method="POST" action="{{ route('verification.send') }}">@csrf<x-primary-button>{{ __('Resend Verification Email') }}</x-primary-button></form>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="underline text-sm text-[#64748B] hover:text-[#1E293B] rounded-md focus:outline-none">{{ __('Log Out') }}</button></form>
        </div>
    </div>
</x-guest-layout>
