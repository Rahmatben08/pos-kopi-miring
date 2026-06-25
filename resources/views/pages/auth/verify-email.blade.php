<x-layout.guest title="Verifikasi Email">
    <div class="min-h-screen flex items-center justify-center bg-surface px-4 py-12">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <span class="material-symbols-outlined text-[64px] text-brand-accent mb-md" style="font-variation-settings: 'FILL' 1;">mark_email_unread</span>
                <h1 class="font-headline-md text-headline-md text-primary mb-sm">Verifikasi Email</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    Kami telah mengirimkan link verifikasi ke email Anda. Silakan cek inbox dan klik link tersebut.
                </p>
            </div>

            <x-card padding="lg">
                @if (session('status') == 'verification-link-sent')
                    <x-ui.alert variant="success" :dismissible="true" class="mb-md">
                        Link verifikasi baru telah dikirim.
                    </x-ui.alert>
                @endif

                <form method="POST" action="{{ route('verification.send') }}" class="space-y-md">
                    @csrf
                    <x-ui.button variant="primary" size="lg" class="w-full">
                        Kirim Ulang Email Verifikasi
                    </x-ui.button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mt-md text-center">
                    @csrf
                    <button type="submit" class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary">
                        Keluar
                    </button>
                </form>
            </x-card>
        </div>
    </div>
</x-layout.guest>
