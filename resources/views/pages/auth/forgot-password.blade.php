<x-layout.guest title="Lupa Password">
    <div class="min-h-screen flex items-center justify-center bg-surface px-4 py-12">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-sm mb-6">
                    <span class="material-symbols-outlined text-brand-accent text-[32px]" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                    <span class="font-headline-sm text-headline-sm text-primary">Kopi Miring</span>
                </a>
                <h1 class="font-headline-md text-headline-md text-primary mb-sm">Lupa Password</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Masukkan email Anda untuk menerima link reset password.</p>
            </div>

            <x-card padding="lg">
                @if (session('status'))
                    <x-ui.alert variant="success" :dismissible="true" class="mb-md">
                        {{ session('status') }}
                    </x-ui.alert>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-md">
                    @csrf
                    <x-ui.input name="email" label="Email" type="email" placeholder="email@contoh.com" required />
                    <x-ui.button variant="primary" size="lg" class="w-full">
                        Kirim Link Reset
                    </x-ui.button>
                </form>

                <div class="mt-md text-center">
                    <a href="{{ route('login') }}" class="font-body-sm text-body-sm text-brand-accent hover:underline">
                        <x-icon name="arrow_back" class="text-[14px] inline" />
                        Kembali ke login
                    </a>
                </div>
            </x-card>
        </div>
    </div>
</x-layout.guest>
