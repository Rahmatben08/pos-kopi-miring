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

            {{-- MASTER DATA — Hanya Super Admin --}}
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

            {{-- SISTEM — Hanya Super Admin --}}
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

        <main class="flex-1 flex flex-col h-full bg-transparent overflow-hidden animate-page-enter relative z-10 print:overflow-visible print:bg-white">
            <header class="print:hidden h-16 border-b border-outline-variant/30 flex items-center px-md justify-between bg-surface/50 backdrop-blur-sm">
                <h1 class="font-headline-md text-headline-md text-primary">{{ $title ?? 'Dashboard' }}</h1>
                <div class="flex items-center gap-sm">
                    <button class="p-2 rounded-full hover:bg-surface-variant transition-colors text-on-surface-variant">
                        <x-icon name="search" />
                    </button>
                    <x-navigation.notification-bell :href="route('admin.notifications.index')" />
                </div>
            </header>

            <div class="flex-1 overflow-auto print:overflow-visible print:p-0 p-md">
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
</x-layout.guest>
