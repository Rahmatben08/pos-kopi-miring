<x-card padding="none" class="bg-brand-dark text-white shadow-xl h-screen w-[300px] flex-shrink-0 flex flex-col">
    <div class="p-md border-b border-white/10 flex flex-col gap-base">
        <x-navigation.sidebar-admin-header />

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
        {{ $slot }}
    </nav>

    <div class="mt-auto p-base border-t border-white/10 bg-black/20">
        <a href="#" class="flex items-center gap-sm px-sm py-2 rounded-lg text-white/70 hover:text-white hover:bg-white/5 transition-colors group">
            <x-icon name="settings" class="text-[20px]" />
            <span class="font-label-md text-label-md">Pengaturan</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-sm px-sm py-2 rounded-lg text-error hover:bg-error/10 transition-colors w-full mt-xs">
                <x-icon name="logout" class="text-[20px]" />
                <span class="font-label-md text-label-md">Keluar</span>
            </button>
        </form>
    </div>
</x-card>
