@props([
    'title' => null,
])

<x-layout.guest :title="$title">
    <div class="flex h-screen w-full overflow-hidden" x-data="{ sidebarOpen: false }">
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
            <div class="bg-brand-dark text-white shadow-xl w-[300px] flex-shrink-0 flex flex-col h-full">
                <div class="p-md border-b border-white/10 flex flex-col gap-base">
                    <div class="flex items-center gap-sm">
                        <span class="material-symbols-outlined text-brand-accent text-[28px]" style="font-family: 'Material Symbols Outlined';">local_cafe</span>
                        <span class="font-headline-md text-headline-md text-white italic">Kopi Miring</span>
                    </div>

                    <div class="flex items-center gap-sm mt-xs p-base rounded-xl bg-white/5 hover:bg-white/10 transition-colors cursor-pointer">
                        <div class="relative">
                            <img
                                src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=C8892A&color=fff"
                                alt="{{ auth()->user()->name }}"
                                class="w-12 h-12 rounded-full object-cover border-2 border-brand-accent/50"
                            >
                            <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-brand-dark"></div>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-label-md text-label-md text-white">{{ auth()->user()->name }}</span>
                            <span class="font-label-sm text-label-sm text-brand-coral bg-brand-coral/10 px-2 py-0.5 rounded-full mt-1 w-fit border border-brand-coral/20">
                                {{ auth()->user()->role->label() }}
                            </span>
                        </div>
                    </div>
                </div>

                <nav class="flex-1 overflow-y-auto py-sm px-base flex flex-col gap-md custom-scrollbar">
                    <div class="flex flex-col gap-xs">
                        <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Overview</span>
                        <a href="{{ route('manager.dashboard') }}" class="flex items-center gap-sm px-sm py-2 rounded-r-lg transition-colors {{ request()->routeIs('manager.dashboard') ? 'bg-brand-accent/15 text-brand-accent border-l-4 border-brand-accent' : 'text-white/70 hover:text-white hover:bg-white/5 border-l-4 border-transparent' }}">
                            <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">dashboard</span>
                            <span class="font-label-md text-label-md">Dashboard</span>
                        </a>
                        <a href="{{ route('manager.live-tracking') }}" class="flex items-center gap-sm px-sm py-2 rounded-r-lg transition-colors {{ request()->routeIs('manager.live-tracking') ? 'bg-brand-accent/15 text-brand-accent border-l-4 border-brand-accent' : 'text-white/70 hover:text-white hover:bg-white/5 border-l-4 border-transparent' }}">
                            <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">map</span>
                            <span class="font-label-md text-label-md">Live Sales Tracking</span>
                        </a>
                    </div>

                    <div class="flex flex-col gap-xs">
                        <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Keuangan</span>
                        <a href="{{ route('manager.reports.financial') }}" class="flex items-center gap-sm px-sm py-2 rounded-r-lg transition-colors {{ request()->routeIs('manager.reports.financial') ? 'bg-brand-accent/15 text-brand-accent border-l-4 border-brand-accent' : 'text-white/70 hover:text-white hover:bg-white/5 border-l-4 border-transparent' }}">
                            <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">monitoring</span>
                            <span class="font-label-md text-label-md">Laporan Keuangan</span>
                        </a>
                    </div>

                    <div class="flex flex-col gap-xs">
                        <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Penjualan</span>
                        <a href="{{ route('manager.reports.sellers') }}" class="flex items-center gap-sm px-sm py-2 rounded-r-lg transition-colors {{ request()->routeIs('manager.reports.sellers') ? 'bg-brand-accent/15 text-brand-accent border-l-4 border-brand-accent' : 'text-white/70 hover:text-white hover:bg-white/5 border-l-4 border-transparent' }}">
                            <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">trending_up</span>
                            <span class="font-label-md text-label-md">Performa Seller</span>
                        </a>
                    </div>

                    <div class="flex flex-col gap-xs pb-md">
                        <span class="font-label-sm text-label-sm text-white/50 px-sm mb-xs uppercase tracking-widest">Sistem</span>
                        <a href="{{ route('manager.audit-log') }}" class="flex items-center gap-sm px-sm py-2 rounded-r-lg transition-colors {{ request()->routeIs('manager.audit-log') ? 'bg-brand-accent/15 text-brand-accent border-l-4 border-brand-accent' : 'text-white/70 hover:text-white hover:bg-white/5 border-l-4 border-transparent' }}">
                            <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">history</span>
                            <span class="font-label-md text-label-md">Audit Log</span>
                        </a>
                    </div>
                </nav>

                <div class="mt-auto p-base border-t border-white/10 bg-black/20">
                    <a href="#" onclick="alert('Fitur Pengaturan sedang dalam tahap pengembangan.')" class="flex items-center gap-sm px-sm py-2 rounded-lg text-white/70 hover:text-white hover:bg-white/5 transition-colors group">
                        <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">settings</span>
                        <span class="font-label-md text-label-md">Pengaturan</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-sm px-sm py-2 rounded-lg text-error hover:bg-error/10 transition-colors w-full mt-xs">
                            <span class="material-symbols-outlined text-[20px]" style="font-family: 'Material Symbols Outlined';">logout</span>
                            <span class="font-label-md text-label-md">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <main class="flex-1 flex flex-col h-full bg-surface-bright overflow-hidden">
            <header class="h-16 border-b border-outline-variant/30 flex items-center px-md justify-between bg-surface/50 backdrop-blur-sm">
                <div class="flex items-center gap-sm min-w-0">
                    <h1 class="font-headline-md text-headline-md text-primary truncate">{{ $title ?? 'Dashboard' }}</h1>
                </div>
                <div class="flex items-center gap-sm flex-shrink-0">
                    <button class="p-2 rounded-full hover:bg-surface-variant transition-colors text-on-surface-variant">
                        <span class="material-symbols-outlined" style="font-family: 'Material Symbols Outlined';">search</span>
                    </button>
                    <x-navigation.notification-bell :href="route('admin.notifications.index')" />
                </div>
            </header>

            <div class="flex-1 overflow-auto p-md pb-24 xl:pb-md">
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
                <x-navigation.bottom-nav-item :href="route('manager.dashboard')" :active="request()->routeIs('manager.dashboard')">
                    <span class="material-symbols-outlined text-[22px]" style="font-family: 'Material Symbols Outlined'; font-variation-settings: 'FILL' {{ request()->routeIs('manager.dashboard') ? '1' : '0' }};">dashboard</span>
                    <span class="text-[10px] font-label-sm">Dashboard</span>
                </x-navigation.bottom-nav-item>
                <x-navigation.bottom-nav-item :href="route('manager.live-tracking')" :active="request()->routeIs('manager.live-tracking')">
                    <span class="material-symbols-outlined text-[22px]" style="font-family: 'Material Symbols Outlined'; font-variation-settings: 'FILL' {{ request()->routeIs('manager.live-tracking') ? '1' : '0' }};">map</span>
                    <span class="text-[10px] font-label-sm">Live</span>
                </x-navigation.bottom-nav-item>
                <x-navigation.bottom-nav-item :href="route('manager.reports.financial')" :active="request()->routeIs('manager.reports.financial') || request()->routeIs('manager.reports.*')">
                    <span class="material-symbols-outlined text-[22px]" style="font-family: 'Material Symbols Outlined'; font-variation-settings: 'FILL' {{ request()->routeIs('manager.reports.financial') || request()->routeIs('manager.reports.*') ? '1' : '0' }};">monitoring</span>
                    <span class="text-[10px] font-label-sm">Laporan</span>
                </x-navigation.bottom-nav-item>
                <button @click="sidebarOpen = true" class="flex flex-col items-center gap-0.5 px-3 py-1.5 rounded-xl transition-colors text-on-surface-variant hover:text-on-surface relative">
                    <span class="material-symbols-outlined text-[22px]" style="font-family: 'Material Symbols Outlined';">menu</span>
                    <span class="text-[10px] font-label-sm">Menu</span>
                </button>
            </div>
        </nav>
    </div>
</x-layout.guest>
