<x-layout.guest title="Lupa Password">
    <div class="min-h-screen flex items-center justify-center bg-surface px-margin-mobile md:px-margin-desktop py-lg">
        <main class="w-full max-w-[440px] mx-auto">
            <div class="text-center mb-lg">
                <h1 class="font-display-lg-mobile text-display-lg-mobile text-primary tracking-tight md:font-display-lg md:text-display-lg">Artisan Roast</h1>
            </div>

            <div class="bg-surface rounded-xl shadow-level1 p-md md:p-lg transition-shadow duration-300 hover:shadow-level2 border border-outline-variant/30">
                <div class="mb-lg text-center">
                    <h2 class="font-headline-md text-headline-md text-primary mb-sm">Lupa Password?</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Masukkan email akunmu, kami kirim link reset</p>
                </div>

                @if (session('status'))
                    <x-ui.alert variant="success" :dismissible="true" class="mb-md">
                        {{ session('status') }}
                    </x-ui.alert>
                @endif

                <form action="{{ route('password.email') }}" class="space-y-md" method="POST">
                    @csrf
                    <div class="relative">
                        <label class="sr-only" for="email">Alamat Email</label>
                        <div class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-on-surface-variant" style="font-variation-settings: 'FILL' 0;">mail</span>
                        </div>
                        <input class="block w-full pl-lg pr-sm py-sm font-body-md text-body-md text-on-surface bg-surface-container-lowest border border-outline-variant rounded-lg focus:ring-1 focus:ring-brand-gold focus:border-brand-gold focus:outline-none transition-colors" id="email" name="email" placeholder="contoh@email.com" required type="email" />
                    </div>

                    <button class="w-full py-sm px-md bg-brand-gold hover:bg-[#b07824] text-on-primary font-label-md text-label-md rounded-lg transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-gold" type="submit">
                        Kirim Link Reset
                    </button>
                </form>

                <div class="mt-lg text-center">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-xs font-label-sm text-label-sm text-secondary hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 0;">arrow_back</span>
                        Kembali ke Login
                    </a>
                </div>
            </div>
        </main>
    </div>
</x-layout.guest>
