@props([
    'title' => null,
])

<x-layout.guest :title="$title">
    <div class="flex h-screen w-full overflow-hidden relative z-0" x-data="{ sidebarOpen: false }">
        {{-- Mesh Gradient Background --}}
        <div class="absolute inset-0 z-[-1] bg-[#fffcf9] pointer-events-none overflow-hidden">
            <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[60%] bg-brand-accent/15 blur-[120px] rounded-full"></div>
            <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[60%] bg-brand-coral/10 blur-[120px] rounded-full"></div>
        </div>

        {{-- Mobile overlay --}}
        <div x-show="sidebarOpen" x-cloak
             class="fixed inset-0 z-20 bg-black/50 xl:hidden"
             @click="sidebarOpen = false"
             x-transition:enter="transition-opacity ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
        </div>

        {{-- Sidebar --}}
        <div class="print:hidden fixed xl:relative z-30 h-full transition-all duration-300"
             :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
             x-cloak>
            <x-navigation.sidebar-admin>
                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Overview</span>
                    <x-navigation.sidebar-admin-item :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        <x-icon name="dashboard" class="text-[20px]" :filled="request()->routeIs('admin.dashboard')" />
                        <span class="font-label-md text-label-md">Dashboard</span>
                    </x-navigation.sidebar-admin-item>
                    <x-navigation.sidebar-admin-item :href="route('admin.notifications.index')" :active="request()->routeIs('admin.notifications')">
                        <x-icon name="notifications" class="text-[20px]" :filled="request()->routeIs('admin.notifications')" />
                        <span class="font-label-md text-label-md">Notifikasi</span>
                    </x-navigation.sidebar-admin-item>
                </div>

                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Keuangan</span>
                    <x-navigation.sidebar-admin-item :href="route('admin.sales.index')" :active="request()->routeIs('admin.sales.*')">
                        <x-icon name="account_balance" class="text-[20px]" :filled="request()->routeIs('admin.sales.verify')" />
                        <span class="font-label-md text-label-md">Verifikasi Transfer</span>
                    </x-navigation.sidebar-admin-item>
                    <x-navigation.sidebar-admin-item :href="route('admin.payments.index')" :active="request()->routeIs('admin.payments.*')">
                        <x-icon name="receipt_long" class="text-[20px]" :filled="request()->routeIs('admin.payments.*')" />
                        <span class="font-label-md text-label-md">Kelola Tagihan</span>
                    </x-navigation.sidebar-admin-item>
                    <x-navigation.sidebar-admin-item :href="route('admin.reports.financial')" :active="request()->routeIs('admin.reports.*')">
                        <x-icon name="monitoring" class="text-[20px]" :filled="request()->routeIs('admin.reports.*')" />
                        <span class="font-label-md text-label-md">Laporan Keuangan</span>
                    </x-navigation.sidebar-admin-item>
                </div>

                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Stok & Distribusi</span>
                    <x-navigation.sidebar-admin-item :href="route('admin.stock.index')" :active="request()->routeIs('admin.stock.*')">
                        <x-icon name="inventory_2" class="text-[20px]" :filled="request()->routeIs('admin.stock.*')" />
                        <span class="font-label-md text-label-md">Stok Gudang</span>
                    </x-navigation.sidebar-admin-item>
                    <x-navigation.sidebar-admin-item :href="route('admin.orders.create')" :active="request()->routeIs('admin.orders.*')">
                        <x-icon name="assignment" class="text-[20px]" :filled="request()->routeIs('admin.orders.*')" />
                        <span class="font-label-md text-label-md">Surat Order</span>
                    </x-navigation.sidebar-admin-item>
                </div>

                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Retur & Penggantian</span>
                    <x-navigation.sidebar-admin-item :href="route('admin.returns.index')" :active="request()->routeIs('admin.returns.*')">
                        <x-icon name="assignment_return" class="text-[20px]" :filled="request()->routeIs('admin.returns.*')" />
                        <span class="font-label-md text-label-md">Verifikasi Retur</span>
                    </x-navigation.sidebar-admin-item>
                    <x-navigation.sidebar-admin-item :href="route('admin.production.replacement')" :active="request()->routeIs('admin.production.*')">
                        <x-icon name="cached" class="text-[20px]" :filled="request()->routeIs('admin.production.*')" />
                        <span class="font-label-md text-label-md">Kopi Pengganti</span>
                    </x-navigation.sidebar-admin-item>
                </div>

                {{-- MASTER DATA --}}
                @if(auth()->user()->isSuperAdmin())
                <div class="flex flex-col gap-xs">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Master Data</span>
                    <x-navigation.sidebar-admin-item :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                        <x-icon name="inventory" class="text-[20px]" :filled="request()->routeIs('admin.products.*')" />
                        <span class="font-label-md text-label-md">Produk</span>
                    </x-navigation.sidebar-admin-item>
                    <x-navigation.sidebar-admin-item :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                        <x-icon name="group" class="text-[20px]" :filled="request()->routeIs('admin.users.*')" />
                        <span class="font-label-md text-label-md">User</span>
                    </x-navigation.sidebar-admin-item>
                    <x-navigation.sidebar-admin-item :href="route('admin.sellers.pending')" :active="request()->routeIs('admin.sellers.*')">
                        <x-icon name="person_add" class="text-[20px]" :filled="request()->routeIs('admin.sellers.*')" />
                        <span class="font-label-md text-label-md">Pendaftaran Seller</span>
                    </x-navigation.sidebar-admin-item>
                </div>
                @endif

                {{-- SISTEM --}}
                @if(auth()->user()->isSuperAdmin())
                <div class="flex flex-col gap-xs pb-md">
                    <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Sistem</span>
                    <x-navigation.sidebar-admin-item :href="route('admin.audit-log.index')" :active="request()->routeIs('admin.audit-log.*')">
                        <x-icon name="history" class="text-[20px]" :filled="request()->routeIs('admin.audit-log.*')" />
                        <span class="font-label-md text-label-md">Audit Log</span>
                    </x-navigation.sidebar-admin-item>
                </div>
                @endif
            </x-navigation.sidebar-admin>
        </div>

        <main class="flex-1 flex flex-col h-full bg-transparent overflow-hidden animate-page-enter relative z-10 print:overflow-visible print:bg-white">
            <header class="print:hidden h-16 border-b border-outline-variant/30 flex items-center px-md justify-between bg-surface/50 backdrop-blur-sm">
                <div class="flex items-center gap-sm min-w-0">
                    <h1 class="font-headline-md text-headline-md text-primary truncate">{{ $title ?? 'Dashboard' }}</h1>
                </div>
                <div class="flex items-center gap-sm flex-shrink-0">
                    <button class="p-2 rounded-full hover:bg-surface-variant transition-colors text-on-surface-variant">
                        <x-icon name="search" />
                    </button>
                    <x-navigation.notification-bell :href="route('admin.notifications.index')" />
                </div>
            </header>

            <div class="flex-1 overflow-auto print:overflow-visible print:p-0 p-md pb-24 xl:pb-md">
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

        {{-- Mobile Bottom Nav --}}
        <nav class="xl:hidden fixed bottom-0 left-0 right-0 bg-surface/90 backdrop-blur-xl border-t border-outline-variant/20 z-40 safe-area-bottom shadow-[0_-4px_20px_rgba(0,0,0,0.06)]">
            <div class="flex items-center justify-around pt-1 pb-1.5">
                <x-navigation.bottom-nav-item :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    <x-icon name="dashboard" class="text-[22px]" :filled="request()->routeIs('admin.dashboard')" />
                    <span class="text-[10px] font-label-sm">Dashboard</span>
                </x-navigation.bottom-nav-item>
                <x-navigation.bottom-nav-item :href="route('admin.sales.index')" :active="request()->routeIs('admin.sales.*')">
                    <x-icon name="account_balance" class="text-[22px]" :filled="request()->routeIs('admin.sales.verify')" />
                    <span class="text-[10px] font-label-sm">Verifikasi</span>
                </x-navigation.bottom-nav-item>
                <x-navigation.bottom-nav-item :href="route('admin.stock.index')" :active="request()->routeIs('admin.stock.*')">
                    <x-icon name="inventory_2" class="text-[22px]" :filled="request()->routeIs('admin.stock.*')" />
                    <span class="text-[10px] font-label-sm">Stok</span>
                </x-navigation.bottom-nav-item>
                <button @click="sidebarOpen = true" class="flex flex-col items-center gap-0.5 px-3 py-1.5 rounded-xl transition-colors text-on-surface-variant hover:text-on-surface relative">
                    <x-icon name="menu" class="text-[22px]" />
                    <span class="text-[10px] font-label-sm">Menu</span>
                </button>
            </div>
        </nav>
    </div>
</x-layout.guest>
