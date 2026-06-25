<x-layout.guest title="Masuk">
    <div class="min-h-screen flex items-center justify-center bg-surface px-4 py-12">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-sm mb-6">
                    <span class="material-symbols-outlined text-brand-accent text-[32px]" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                    <span class="font-headline-sm text-headline-sm text-primary">Kopi Miring</span>
                </a>
                <h1 class="font-headline-md text-headline-md text-primary mb-sm">Masuk ke Akun</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Selamat datang kembali! Silakan masuk.</p>
            </div>

            <x-card padding="lg">
                @if (session('status'))
                    <x-ui.alert variant="success" :dismissible="true" class="mb-md">
                        {{ session('status') }}
                    </x-ui.alert>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-md">
                    @csrf
                    <x-ui.input name="email" label="Email" type="email" placeholder="email@contoh.com" required />
                    <x-ui.input name="password" label="Password" type="password" placeholder="Masukkan password" required />

                    <div class="flex flex-col gap-2">
                        <label class="font-label-sm text-label-sm text-on-surface-variant">Pilih Role</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                            @foreach (\App\Enums\UserRole::cases() as $role)
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="role" value="{{ $role->value }}" class="peer sr-only" {{ $loop->first ? 'checked' : '' }} required>
                                    <div class="px-3 py-2 rounded-lg border border-outline-variant text-center font-label-sm text-label-sm peer-checked:border-brand-accent peer-checked:bg-brand-accent/10 peer-checked:text-brand-accent transition-colors">
                                        {{ $role->label() }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-outline-variant text-brand-accent focus:ring-brand-accent">
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="font-body-sm text-body-sm text-brand-accent hover:underline">Lupa password?</a>
                    </div>

                    <x-ui.button :tag="'button'" :type="'submit'" variant="primary" size="lg" class="w-full">
                        Masuk
                    </x-ui.button>
                </form>

                <div class="mt-md text-center">
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-brand-accent hover:underline">Daftar sekarang</a>
                    </p>
                </div>
            </x-card>
        </div>
    </div>
</x-layout.guest>
