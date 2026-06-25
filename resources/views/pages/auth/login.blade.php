<x-layout.guest title="Masuk">
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>

    <div class="flex w-full h-screen">
        <!-- Left Panel (40% width) - Hidden on mobile, shown on lg+ -->
        <section class="hidden lg:flex flex-col w-[40%] bg-primary-container relative overflow-hidden text-on-primary">
            <!-- Background Image -->
            <div class="absolute inset-0 z-0">
                <img
                    class="w-full h-full object-cover opacity-40 mix-blend-multiply"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA2QRy2HeI8YcxjBo2zsRflgQ9kw8xnID8AF51AQRV2NtdGMJSuRPBQW6UPLwH6jNbOasAaEKb08gWaAxDFnsqs19eDsrQER3Ro0ZG8MryKRQzbaPCI0TG5joLeEB1tNubbyljEG6hunJC_JegdRK-Lw_gblZQOSNEs6QvsnbY2UOPLwy7lD8MkUsv-P84W0kIvJmNKj8yFhLB0HUaFR4eQa6AgcGJQfPlDweK1LjlcaJPAhcNHU8m0PgUuhiVqtjgzEMcrYVNCc0w"
                    alt="Premium coffee beans scattered around a rustic burlap coffee bag"
                />
            </div>

            <!-- Content overlay -->
            <div class="relative z-10 flex flex-col justify-between h-full p-margin-desktop">
                <div class="mt-xl">
                    <h1 class="font-display-lg text-display-lg text-on-primary mb-sm">Selamat Datang Kembali</h1>
                    <p class="font-body-lg text-body-lg text-on-primary/80">Kelola distribusi kopi Anda dengan mudah</p>
                </div>

                <!-- Floating Stats Cards -->
                <div class="space-y-md mb-xl">
                    <!-- Stat Card 1 -->
                    <div class="glass-card rounded-xl p-md flex items-center shadow-[0px_8px_30px_rgba(61,28,2,0.12)]">
                        <span class="material-symbols-outlined text-[32px] text-inverse-primary mr-md" style="font-variation-settings: 'FILL' 1;">groups</span>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-primary/70 mb-xs">Total Seller Today</p>
                            <p class="font-headline-sm text-headline-sm text-on-primary">{{ number_format(\App\Models\User::where('role', 'seller')->count()) }}</p>
                        </div>
                    </div>

                    <!-- Stat Card 2 -->
                    <div class="glass-card rounded-xl p-md flex items-center shadow-[0px_8px_30px_rgba(61,28,2,0.12)] ml-lg">
                        <span class="material-symbols-outlined text-[32px] text-inverse-primary mr-md" style="font-variation-settings: 'FILL' 1;">payments</span>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-primary/70 mb-xs">Transaksi Hari Ini</p>
                            <p class="font-headline-sm text-headline-sm text-on-primary">{{ \App\Models\Sale::whereDate('created_at', today())->sum('total_price') ? 'Rp ' . number_format(\App\Models\Sale::whereDate('created_at', today())->sum('total_price'), 0, ',', '.') : 'Rp 0' }}</p>
                        </div>
                    </div>

                    <!-- Stat Card 3 -->
                    <div class="glass-card rounded-xl p-md flex items-center shadow-[0px_8px_30px_rgba(61,28,2,0.12)]">
                        <span class="material-symbols-outlined text-[32px] text-inverse-primary mr-md" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-primary/70 mb-xs">Stok Tersedia</p>
                            <p class="font-headline-sm text-headline-sm text-on-primary">{{ number_format(\App\Models\ProductVariant::sum('stock_quantity') / 1000, 1) }} Ton</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Right Panel (60% width) -->
        <section class="flex-1 bg-surface-container-lowest flex items-center justify-center p-margin-mobile lg:p-margin-desktop overflow-y-auto">
            <div class="w-full max-w-[480px]">
                <!-- Logo -->
                <div class="text-center mb-xl">
                    <a href="{{ route('home') }}" class="inline-block font-headline-md text-headline-md text-primary italic hover:opacity-80 transition-opacity">
                        Kopi Miring
                    </a>
                </div>

                <!-- Form Header -->
                <div class="mb-lg">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-xs font-bold">Masuk ke Akun Anda</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Silakan masukkan detail login Anda.</p>
                </div>

                <!-- Alert -->
                @if (session('status'))
                    <x-ui.alert variant="success" :dismissible="true" class="mb-md">
                        {{ session('status') }}
                    </x-ui.alert>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-md">
                    @csrf
                    <input type="hidden" name="role" id="selectedRoleForm" value="{{ \App\Enums\UserRole::cases()[0]->value }}">

                    <!-- Email Input -->
                    <div>
                        <label class="sr-only" for="email">Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none">
                                <span class="material-symbols-outlined text-outline">mail</span>
                            </div>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="Email Address"
                                class="w-full pl-lg pr-md py-sm bg-transparent border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary transition-colors @error('email') border-error @enderror"
                            />
                        </div>
                        @error('email')
                            <p class="text-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label class="sr-only" for="password">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none">
                                <span class="material-symbols-outlined text-outline">lock</span>
                            </div>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Password"
                                class="w-full pl-lg pr-lg py-sm bg-transparent border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary transition-colors @error('password') border-error @enderror"
                            />
                            <div class="absolute inset-y-0 right-0 pr-sm flex items-center">
                                <button type="button" onclick="togglePassword()" class="text-outline hover:text-primary focus:outline-none">
                                    <span class="material-symbols-outlined" id="visibilityIcon">visibility</span>
                                </button>
                            </div>
                        </div>
                        @error('password')
                            <p class="text-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input
                                id="remember-me"
                                type="checkbox"
                                name="remember"
                                class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary bg-transparent cursor-pointer"
                            />
                            <label for="remember-me" class="ml-2 block font-body-sm text-body-sm text-on-surface-variant cursor-pointer">
                                Ingat saya
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="font-label-sm text-label-sm text-[#C8892A] hover:text-[#b07825] transition-colors">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button
                            type="submit"
                            class="w-full flex justify-center py-sm px-md border border-transparent rounded-lg shadow-sm font-label-md text-label-md text-white bg-gradient-to-r from-[#C8892A] to-[#E5A84D] hover:from-[#b07825] hover:to-[#C8892A] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C8892A] transition-all"
                        >
                            Masuk
                        </button>
                    </div>
                </form>

                <!-- Divider -->
                <div class="mt-lg">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-surface-variant"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-surface-container-lowest text-on-surface-variant font-body-sm text-body-sm">
                                atau masuk sebagai
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Role Selection -->
                <div class="mt-lg flex flex-wrap gap-sm justify-center">
                    @foreach (\App\Enums\UserRole::cases() as $role)
                        <button
                            type="button"
                            onclick="selectRole('{{ $role->value }}')"
                            id="role-{{ $loop->index }}"
                            class="px-md py-xs rounded-full border border-outline-variant font-label-sm text-label-sm text-on-surface-variant hover:border-primary hover:text-primary transition-colors focus:ring-2 focus:ring-primary focus:outline-none {{ $loop->first ? 'bg-surface-container' : '' }}"
                        >
                            {{ $role->label() }}
                        </button>
                    @endforeach
                </div>

                <!-- Footer -->
                <div class="mt-xl text-center">
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Belum punya akun?
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="font-label-sm text-label-sm text-primary hover:underline underline-offset-4 ml-1">
                                Daftar sebagai Seller →
                            </a>
                        @endif
                    </p>
                </div>
            </div>
        </section>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const visibilityIcon = document.getElementById('visibilityIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                visibilityIcon.textContent = 'visibility_off';
            } else {
                passwordInput.type = 'password';
                visibilityIcon.textContent = 'visibility';
            }
        }

        function selectRole(roleValue) {
            // Update hidden input
            document.getElementById('selectedRoleForm').value = roleValue;
            // Update button styles
            const buttons = document.querySelectorAll('[id^="role-"]');
            buttons.forEach(btn => btn.classList.remove('bg-surface-container'));
            // Highlight the correct button based on role
            const roleLabels = {
                'super_admin': 'Super Admin',
                'admin': 'Admin',
                'manager': 'Manager',
                'seller': 'Seller',
                'produksi': 'Tim Produksi'
            };
            const targetLabel = roleLabels[roleValue];
            buttons.forEach(btn => {
                if (btn.textContent.trim() === targetLabel) {
                    btn.classList.add('bg-surface-container');
                }
            });
        }

        // Auto-detect role from email domain
        document.getElementById('email').addEventListener('blur', function() {
            const email = this.value.toLowerCase();
            const roleMap = {
                'superadmin@kopimiring.id': 'super_admin',
                'admin@kopimiring.id': 'admin',
                'manager@kopimiring.id': 'manager',
                'seller@kopimiring.id': 'seller',
                'kopigandaria@kopimiring.id': 'seller'
            };
            if (roleMap[email]) {
                selectRole(roleMap[email]);
                // Highlight the correct button
                const buttons = document.querySelectorAll('[id^="role-"]');
                buttons.forEach(btn => {
                    btn.classList.remove('bg-surface-container');
                    if (btn.textContent.trim() === getRoleLabel(roleMap[email])) {
                        btn.classList.add('bg-surface-container');
                    }
                });
            }
        });

        function getRoleLabel(roleValue) {
            const labels = {
                'super_admin': 'Super Admin',
                'admin': 'Admin',
                'manager': 'Manajer',
                'seller': 'Seller',
                'produksi': 'Tim Produksi'
            };
            return labels[roleValue] || '';
        }
    </script>
</x-layout.guest>
