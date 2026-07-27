<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Tim Produksi' }} - Kopi Miring</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <style>
        :root {
            --font-headline: 'Playfair Display', serif;
            --font-body: 'Inter', sans-serif;
        }

        body {
            font-family: var(--font-body);
            background-color: #faf7f5;
        }

        .font-headline {
            font-family: var(--font-headline);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.04);
            border-radius: 1rem;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">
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
        <aside class="print:hidden fixed xl:relative z-30 h-full transition-all duration-300"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               x-cloak>
            <div class="w-64 bg-gradient-to-b from-amber-900 to-amber-950 text-white flex flex-col shadow-xl h-full">
                <div class="p-6 border-b border-amber-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-amber-700 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined text-2xl">local_cafe</span>
                        </div>
                        <div>
                            <h1 class="font-headline text-xl font-bold">Kopi Miring</h1>
                            <p class="text-xs text-amber-200">Tim Produksi</p>
                        </div>
                    </div>
                </div>

                <nav class="flex-1 overflow-y-auto py-6">
                    <ul class="space-y-1 px-3">
                        <li>
                            <a href="{{ route('production.dashboard') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-amber-800 transition-colors {{ request()->routeIs('production.dashboard') ? 'bg-amber-800' : '' }}">
                                <span class="material-symbols-outlined">dashboard</span>
                                <span class="font-medium">Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('production.batch') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-amber-800 transition-colors {{ request()->routeIs('production.batch*') ? 'bg-amber-800' : '' }}">
                                <span class="material-symbols-outlined">inventory_2</span>
                                <span class="font-medium">Batch Produksi</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('production.replacement') }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-amber-800 transition-colors {{ request()->routeIs('production.replacement') ? 'bg-amber-800' : '' }}">
                                <span class="material-symbols-outlined">swap_horiz</span>
                                <span class="font-medium">Kopi Pengganti</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="p-4 border-t border-amber-800">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-amber-700 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined">person</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-amber-200">Tim Produksi</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-amber-800 hover:bg-amber-700 rounded-lg transition-colors text-sm font-medium">
                            <span class="material-symbols-outlined text-lg">logout</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white/80 backdrop-blur-sm border-b border-amber-100 flex items-center px-4 justify-end">
                <h1 class="font-headline text-lg text-amber-950 truncate mr-auto">{{ $title ?? 'Dashboard' }}</h1>
            </header>

            <div class="flex-1 overflow-y-auto p-4 md:p-8 pb-24 xl:pb-8">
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
        <nav class="xl:hidden fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-xl border-t border-amber-100/50 z-40 safe-area-bottom shadow-[0_-4px_20px_rgba(0,0,0,0.06)]">
            <div class="flex items-center justify-around pt-1 pb-1.5">
                @php $isDashActive = request()->routeIs('production.dashboard'); @endphp
                <a href="{{ route('production.dashboard') }}"
                   class="flex flex-col items-center gap-0.5 px-3 py-1.5 rounded-xl transition-colors relative {{ $isDashActive ? 'text-amber-700' : 'text-amber-400 hover:text-amber-600' }}">
                    <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' {{ $isDashActive ? '1' : '0' }};">dashboard</span>
                    <span class="text-[10px] font-label-sm">Dashboard</span>
                    @if($isDashActive)<span class="absolute -top-0.5 left-1/2 -translate-x-1/2 w-6 h-0.5 rounded-full bg-amber-600"></span>@endif
                </a>
                @php $isBatchActive = request()->routeIs('production.batch*'); @endphp
                <a href="{{ route('production.batch') }}"
                   class="flex flex-col items-center gap-0.5 px-3 py-1.5 rounded-xl transition-colors relative {{ $isBatchActive ? 'text-amber-700' : 'text-amber-400 hover:text-amber-600' }}">
                    <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' {{ $isBatchActive ? '1' : '0' }};">inventory_2</span>
                    <span class="text-[10px] font-label-sm">Batch</span>
                    @if($isBatchActive)<span class="absolute -top-0.5 left-1/2 -translate-x-1/2 w-6 h-0.5 rounded-full bg-amber-600"></span>@endif
                </a>
                <button @click="sidebarOpen = true"
                        class="flex flex-col items-center gap-0.5 px-3 py-1.5 rounded-xl transition-colors text-amber-400 hover:text-amber-600 relative">
                    <span class="material-symbols-outlined text-[22px]">menu</span>
                    <span class="text-[10px] font-label-sm">Menu</span>
                </button>
            </div>
        </nav>
    </div>

    <style>
        .safe-area-bottom {
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
    </style>
</body>
</html>
