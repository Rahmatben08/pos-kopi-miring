<x-layout.guest title="Reset Password">
    <div class="min-h-screen flex items-center justify-center bg-surface px-4 py-12">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-sm mb-6">
                    <span class="material-symbols-outlined text-brand-accent text-[32px]" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                    <span class="font-headline-sm text-headline-sm text-primary">Kopi Miring</span>
                </a>
                <h1 class="font-headline-md text-headline-md text-primary mb-sm">Reset Password</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Buat password baru untuk akun Anda.</p>
            </div>

            <x-card padding="lg">
                <form method="POST" action="{{ route('password.store') }}" class="space-y-md">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">
                    <x-ui.input name="email" label="Email" type="email" :value="old('email', $request->email)" required />
                    <x-ui.input name="password" label="Password Baru" type="password" placeholder="Min. 8 karakter" required />
                    <x-ui.input name="password_confirmation" label="Konfirmasi Password" type="password" placeholder="Ulangi password baru" required />
                    <x-ui.button variant="primary" size="lg" class="w-full">
                        Reset Password
                    </x-ui.button>
                </form>
            </x-card>
        </div>
    </div>
</x-layout.guest>
