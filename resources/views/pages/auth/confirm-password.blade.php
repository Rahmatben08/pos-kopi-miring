<x-layout.guest title="Konfirmasi Password">
    <div class="min-h-screen flex items-center justify-center bg-surface px-4 py-12">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <span class="material-symbols-outlined text-[64px] text-brand-accent mb-md" style="font-variation-settings: 'FILL' 1;">lock</span>
                <h1 class="font-headline-md text-headline-md text-primary mb-sm">Konfirmasi Password</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    Silakan konfirmasi password Anda untuk melanjutkan.
                </p>
            </div>

            <x-card padding="lg">
                <form method="POST" action="{{ route('password.confirm') }}" class="space-y-md">
                    @csrf
                    <x-ui.input name="password" label="Password" type="password" placeholder="Masukkan password" required />
                    <x-ui.button variant="primary" size="lg" class="w-full">
                        Konfirmasi
                    </x-ui.button>
                </form>
            </x-card>
        </div>
    </div>
</x-layout.guest>
