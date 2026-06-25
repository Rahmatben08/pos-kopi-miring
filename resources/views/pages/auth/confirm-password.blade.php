<x-layout.guest title="Konfirmasi Password">
    <div class="min-h-screen flex items-center justify-center bg-surface px-margin-mobile md:px-margin-desktop py-lg">
        <div class="w-full max-w-md">
            <div class="bg-surface rounded-xl shadow-level1 p-md md:p-lg border border-outline-variant/30">
                <div class="text-center mb-lg">
                    <span class="material-symbols-outlined text-[64px] text-brand-gold mb-md block" style="font-variation-settings: 'FILL' 1;">lock</span>
                    <h1 class="font-headline-md text-headline-md text-primary mb-sm">Konfirmasi Password</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Silakan konfirmasi password Anda untuk melanjutkan.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.confirm') }}" class="space-y-md">
                    @csrf
                    <div class="relative">
                        <label class="sr-only" for="password">Password</label>
                        <div class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-on-surface-variant">lock</span>
                        </div>
                        <input class="block w-full pl-lg pr-sm py-sm font-body-md text-body-md text-on-surface bg-surface-container-lowest border border-outline-variant rounded-lg focus:ring-1 focus:ring-brand-gold focus:border-brand-gold focus:outline-none transition-colors" id="password" name="password" placeholder="Masukkan password" type="password" required />
                    </div>

                    <button class="w-full py-sm px-md bg-brand-gold hover:bg-[#b07824] text-on-primary font-label-md text-label-md rounded-lg transition-colors shadow-sm" type="submit">
                        Konfirmasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout.guest>
