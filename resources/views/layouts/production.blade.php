<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Tim Produksi' }} - Kopi Miring</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Material Symbols --}}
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
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        {{-- Sidebar --}}
        <aside class="w-64 bg-gradient-to-b from-amber-900 to-amber-950 text-white flex flex-col shadow-xl">
            {{-- Logo --}}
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
            
            {{-- Navigation --}}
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
            
            {{-- User Info --}}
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
        </aside>
        
        {{-- Main Content --}}
        <main class="flex-1 overflow-y-auto">
            <div class="p-8">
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
</body>
</html>
