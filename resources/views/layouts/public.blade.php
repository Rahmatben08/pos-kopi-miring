@props([
    'title' => null,
])

<x-layout.guest :title="$title">
    <div class="flex flex-col min-h-screen">
        <header class="bg-surface-container-lowest border-b border-outline-variant/20 sticky top-0 z-40" x-data="{ mobileNavOpen: false }">
            <div class="max-w-container-max mx-auto px-md h-16 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-sm flex-shrink-0">
                    <span class="material-symbols-outlined text-brand-accent text-[28px]" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                    <span class="font-headline-sm text-headline-sm text-primary">Kopi Miring</span>
                </a>

                <nav class="hidden md:flex items-center gap-md">
                    <a href="{{ route('home') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Beranda</a>
                    <a href="{{ route('catalog') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Katalog</a>
                    <a href="{{ route('about') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Tentang</a>
                    <a href="{{ route('contact') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Kontak</a>
                </nav>

                <div class="flex items-center gap-sm">
                    @auth
                        @php
                            $dashboardRoute = match (true) {
                                auth()->user()->isSuperAdmin() => route('admin.dashboard'),
                                auth()->user()->isAdmin() => route('admin.dashboard'),
                                auth()->user()->isManager() => route('manager.dashboard'),
                                auth()->user()->isSeller() => route('seller.dashboard'),
                                auth()->user()->isProduksi() => route('production.dashboard'),
                                default => route('home'),
                            };
                        @endphp
                        @if($dashboardRoute !== route('home'))
                            <x-ui.button :tag="'a'" :href="$dashboardRoute" variant="primary" size="sm" class="hidden sm:inline-flex">Dashboard</x-ui.button>
                        @endif
                        <form method="POST" action="{{ route('logout') ?? '/logout' }}" class="inline">
                            @csrf
                            <x-ui.button :tag="'button'" type="submit" variant="outline" size="sm" class="hidden sm:inline-flex">Keluar</x-ui.button>
                        </form>
                    @else
                        <x-ui.button :tag="'a'" :href="route('login')" variant="outline" size="sm" class="hidden sm:inline-flex">Masuk</x-ui.button>
                        <x-ui.button :tag="'a'" :href="route('register')" variant="primary" size="sm" class="hidden sm:inline-flex">Daftar</x-ui.button>
                    @endauth

                    {{-- Mobile hamburger --}}
                    <button @click="mobileNavOpen = !mobileNavOpen" class="md:hidden p-2 -mr-2 rounded-full hover:bg-surface-variant transition-colors text-on-surface-variant">
                        <span class="material-symbols-outlined" x-show="!mobileNavOpen">menu</span>
                        <span class="material-symbols-outlined" x-show="mobileNavOpen" x-cloak>close</span>
                    </button>
                </div>
            </div>

            {{-- Mobile nav dropdown --}}
            <div x-show="mobileNavOpen" x-cloak
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="md:hidden bg-surface-container-lowest border-t border-outline-variant/20 px-md py-md">
                <nav class="flex flex-col gap-sm mb-md">
                    <a href="{{ route('home') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors px-sm py-2 rounded-lg hover:bg-surface-variant">Beranda</a>
                    <a href="{{ route('catalog') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors px-sm py-2 rounded-lg hover:bg-surface-variant">Katalog</a>
                    <a href="{{ route('about') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors px-sm py-2 rounded-lg hover:bg-surface-variant">Tentang</a>
                    <a href="{{ route('contact') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors px-sm py-2 rounded-lg hover:bg-surface-variant">Kontak</a>
                </nav>
                <div class="flex flex-col gap-sm">
                    @auth
                        @php
                            $dashboardRoute = match (true) {
                                auth()->user()->isSuperAdmin() => route('admin.dashboard'),
                                auth()->user()->isAdmin() => route('admin.dashboard'),
                                auth()->user()->isManager() => route('manager.dashboard'),
                                auth()->user()->isSeller() => route('seller.dashboard'),
                                auth()->user()->isProduksi() => route('production.dashboard'),
                                default => route('home'),
                            };
                        @endphp
                        @if($dashboardRoute !== route('home'))
                            <x-ui.button :tag="'a'" :href="$dashboardRoute" variant="primary" size="md" class="w-full">Dashboard</x-ui.button>
                        @endif
                        <form method="POST" action="{{ route('logout') ?? '/logout' }}" class="w-full">
                            @csrf
                            <x-ui.button :tag="'button'" type="submit" variant="outline" size="md" class="w-full">Keluar</x-ui.button>
                        </form>
                    @else
                        <x-ui.button :tag="'a'" :href="route('login')" variant="outline" size="md" class="w-full">Masuk</x-ui.button>
                        <x-ui.button :tag="'a'" :href="route('register')" variant="primary" size="md" class="w-full">Daftar</x-ui.button>
                    @endauth
                </div>
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="bg-primary text-white mt-xl">
            <div class="max-w-container-max mx-auto px-md py-lg">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-md">
                    <div>
                        <div class="flex items-center gap-sm mb-sm">
                            <span class="material-symbols-outlined text-brand-accent text-[24px]" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                            <span class="font-headline-sm text-headline-sm">Kopi Miring</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-white/70">Menghubungkan petani kopi Indonesia dengan dunia.</p>
                    </div>
                    <div>
                        <h4 class="font-label-md text-label-md mb-sm">Navigasi</h4>
                        <ul class="space-y-xs">
                            <li><a href="{{ route('home') }}" class="font-body-sm text-body-sm text-white/70 hover:text-white">Beranda</a></li>
                            <li><a href="{{ route('catalog') }}" class="font-body-sm text-body-sm text-white/70 hover:text-white">Katalog</a></li>
                            <li><a href="{{ route('about') }}" class="font-body-sm text-body-sm text-white/70 hover:text-white">Tentang Kami</a></li>
                            <li><a href="{{ route('contact') }}" class="font-body-sm text-body-sm text-white/70 hover:text-white">Kontak</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-label-md text-label-md mb-sm">Akun</h4>
                        <ul class="space-y-xs">
                            <li><a href="{{ route('login') }}" class="font-body-sm text-body-sm text-white/70 hover:text-white">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="font-body-sm text-body-sm text-white/70 hover:text-white">Daftar Seller</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-label-md text-label-md mb-sm">Kontak</h4>
                        <ul class="space-y-xs">
                            <li class="font-body-sm text-body-sm text-white/70">info@kopimiring.id</li>
                            <li class="font-body-sm text-body-sm text-white/70">+62 812-3456-7890</li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-white/10 mt-md pt-md text-center">
                    <p class="font-body-sm text-body-sm text-white/50">&copy; {{ date('Y') }} Kopi Miring. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
</x-layout.guest>
