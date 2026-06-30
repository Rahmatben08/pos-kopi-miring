@props([
    'title' => null,
])

<x-layout.guest :title="$title">
    <div class="flex h-screen w-full overflow-hidden relative z-0">
        {{-- Mesh Gradient Background --}}
        <div class="absolute inset-0 z-[-1] bg-[#fffcf9] pointer-events-none overflow-hidden">
            <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[60%] bg-brand-accent/15 blur-[120px] rounded-full"></div>
            <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[60%] bg-brand-coral/10 blur-[120px] rounded-full"></div>
        </div>
        <aside class="w-[256px] h-full flex-shrink-0 flex flex-col bg-[#2A1301]/85 backdrop-blur-2xl text-white shadow-[10px_0_30px_rgba(0,0,0,0.1)] transition-all duration-300 border-r border-white/10 relative z-10">
            <div class="p-md border-b border-white/10">
                <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-sm">
                    <x-icon name="local_cafe" :filled="true" class="text-[28px] text-brand-accent" />
                    <span class="font-headline-sm text-headline-sm text-white tracking-tight">Kopi Miring</span>
                </a>
                <div class="flex items-center gap-sm mt-sm p-base rounded-xl bg-white/5">
                    <img
                        src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=C8892A&color=fff"
                        alt="{{ auth()->user()->name }}"
                        class="w-10 h-10 rounded-full object-cover"
                    >
                    <div class="flex flex-col">
                        <span class="font-label-md text-label-md text-white">{{ auth()->user()->name }}</span>
                        <span class="font-label-sm text-label-sm text-brand-accent">Seller</span>
                    </div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto py-sm px-base flex flex-col gap-xs custom-scrollbar">
                <x-navigation.sidebar-seller-item :href="route('seller.dashboard')" :active="request()->routeIs('seller.dashboard')">
                    <x-icon name="dashboard" class="text-[20px]" :filled="request()->routeIs('seller.dashboard')" />
                    <span>Dashboard</span>
                </x-navigation.sidebar-seller-item>
                <x-navigation.sidebar-seller-item :href="route('seller.sales.create')" :active="request()->routeIs('seller.sales.*')">
                    <x-icon name="add_shopping_cart" class="text-[20px]" :filled="request()->routeIs('seller.sales.*')" />
                    <span>Input Penjualan</span>
                </x-navigation.sidebar-seller-item>
                <x-navigation.sidebar-seller-item :href="route('seller.sales.history')" :active="request()->routeIs('seller.sales.history')">
                    <x-icon name="history" class="text-[20px]" :filled="request()->routeIs('seller.sales.history')" />
                    <span>Riwayat Penjualan</span>
                </x-navigation.sidebar-seller-item>
                <x-navigation.sidebar-seller-item :href="route('seller.stock.index')" :active="request()->routeIs('seller.stock.*')">
                    <x-icon name="inventory_2" class="text-[20px]" :filled="request()->routeIs('seller.stock.*')" />
                    <span>Stok Etalase</span>
                </x-navigation.sidebar-seller-item>
                <x-navigation.sidebar-seller-item :href="route('seller.returns.create')" :active="request()->routeIs('seller.returns.*')">
                    <x-icon name="assignment_return" class="text-[20px]" :filled="request()->routeIs('seller.returns.*')" />
                    <span>Input Retur</span>
                </x-navigation.sidebar-seller-item>
                <x-navigation.sidebar-seller-item :href="route('seller.payments.index')" :active="request()->routeIs('seller.payments.*')">
                    <x-icon name="payments" class="text-[20px]" :filled="request()->routeIs('seller.payments.*')" />
                    <span>Tagihan</span>
                </x-navigation.sidebar-seller-item>
                <x-navigation.sidebar-seller-item :href="route('seller.profile.edit')" :active="request()->routeIs('seller.profile.*')">
                    <x-icon name="store" class="text-[20px]" :filled="request()->routeIs('seller.profile.*')" />
                    <span>Profil Toko</span>
                </x-navigation.sidebar-seller-item>
                <x-navigation.sidebar-seller-item :href="route('seller.evaluation')" :active="request()->routeIs('seller.evaluation')">
                    <x-icon name="assessment" class="text-[20px]" :filled="request()->routeIs('seller.evaluation')" />
                    <span>Evaluasi</span>
                </x-navigation.sidebar-seller-item>
            </nav>

            <div class="p-base border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-sm px-sm py-2 rounded-lg text-white/70 hover:text-white hover:bg-white/5 transition-colors w-full">
                        <x-icon name="logout" class="text-[20px]" />
                        <span class="font-label-md text-label-md">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-full bg-transparent overflow-hidden animate-page-enter relative z-10">
            <header class="h-16 border-b border-outline-variant/30 flex items-center px-md justify-between bg-surface/50 backdrop-blur-sm">
                <h1 class="font-headline-md text-headline-md text-primary">{{ $title ?? 'Dashboard' }}</h1>
                <div class="flex items-center gap-sm">
                    <x-navigation.notification-bell :href="route('seller.dashboard')" />
                </div>
            </header>

            <div class="flex-1 overflow-auto p-md pb-24">
                @if (session('success'))
                    <x-ui.alert variant="success" class="mb-md" dismissible>
                        {{ session('success') }}
                    </x-ui.alert>
                @endif
                @if (session('error'))
                    <x-ui.alert variant="error" class="mb-md" dismissible>
                        {{ session('error') }}
                    </x-ui.alert>
                @endif
                @if ($errors->any())
                    <x-ui.alert variant="error" title="Ada kesalahan" class="mb-md" dismissible>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-ui.alert>
                @endif

                {{ $slot }}
            </div>
        </main>
    </div>

    <nav class="fixed bottom-0 left-0 right-0 bg-surface-container-lowest border-t border-outline-variant/30 md:hidden z-40">
        <div class="flex items-center justify-around py-2">
            <x-navigation.bottom-nav-item :href="route('seller.dashboard')" :active="request()->routeIs('seller.dashboard')">
                <x-icon name="dashboard" class="text-[20px]" />
                <span class="text-[10px]">Dashboard</span>
            </x-navigation.bottom-nav-item>
            <x-navigation.bottom-nav-item :href="route('seller.sales.create')" :active="request()->routeIs('seller.sales.create')">
                <x-icon name="add_shopping_cart" class="text-[20px]" />
                <span class="text-[10px]">Jual</span>
            </x-navigation.bottom-nav-item>
            <x-navigation.bottom-nav-item :href="route('seller.stock.index')" :active="request()->routeIs('seller.stock.*')">
                <x-icon name="inventory_2" class="text-[20px]" />
                <span class="text-[10px]">Stok</span>
            </x-navigation.bottom-nav-item>
            <x-navigation.bottom-nav-item :href="route('seller.profile.edit')" :active="request()->routeIs('seller.profile.*')">
                <x-icon name="person" class="text-[20px]" />
                <span class="text-[10px]">Profil</span>
            </x-navigation.bottom-nav-item>
        </div>
    </nav>
</x-layout.guest>
