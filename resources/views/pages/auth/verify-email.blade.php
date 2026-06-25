<x-layout.guest title="Verifikasi Email">
    <div class="min-h-screen flex items-center justify-center bg-surface px-margin-mobile md:px-margin-desktop py-lg">
        <div class="w-full max-w-md">
            <div class="bg-surface rounded-xl shadow-level1 p-md md:p-lg border border-outline-variant/30">
                <div class="text-center mb-lg">
                    <span class="material-symbols-outlined text-[64px] text-brand-gold mb-md block" style="font-variation-settings: 'FILL' 1;">mark_email_unread</span>
                    <h1 class="font-headline-md text-headline-md text-primary mb-sm">Verifikasi Email</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Kami telah mengirimkan link verifikasi ke email Anda. Silakan cek inbox dan klik link tersebut.
                    </p>
                </div>

                @if (session('status') == 'verification-link-sent')
                    <x-ui.alert variant="success" :dismissible="true" class="mb-md">
                        Link verifikasi baru telah dikirim.
                    </x-ui.alert>
                @endif

                <form method="POST" action="{{ route('verification.send') }}" class="space-y-md">
                    @csrf
                    <button class="w-full py-sm px-md bg-brand-gold hover:bg-[#b07824] text-on-primary font-label-md text-label-md rounded-lg transition-colors shadow-sm" type="submit">
                        Kirim Ulang Email Verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mt-md text-center">
                    @csrf
                    <button type="submit" class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout.guest>
