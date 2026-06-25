<x-layout.admin title="Notifikasi">
    <main class="flex-1 md:ml-64 mt-16 pt-lg px-margin-mobile md:px-margin-desktop pb-32 md:pb-lg w-full max-w-container-max mx-auto">
        {{-- Header Section --}}
        <header class="mb-lg flex flex-col md:flex-row md:items-end justify-between gap-md">
            <div>
                <h1 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-primary mb-2">Pusat Notifikasi</h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant">Kelola dan pantau semua aktivitas sistem.</p>
            </div>
            {{-- Filters --}}
            <div class="flex flex-wrap items-center gap-sm bg-surface-container-lowest p-xs rounded-xl shadow-sm border border-surface-dim">
                <div class="relative group">
                    <select class="appearance-none bg-transparent border border-outline-variant text-on-surface font-label-md text-label-md py-2 pl-3 pr-8 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary hover:border-outline transition-colors cursor-pointer">
                        <option value="">Semua Tipe</option>
                        <option value="payment">Payment</option>
                        <option value="stock">Stock</option>
                        <option value="return">Return</option>
                        <option value="system">System</option>
                        <option value="production">Production</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
                </div>
                <div class="relative group">
                    <select class="appearance-none bg-transparent border border-outline-variant text-on-surface font-label-md text-label-md py-2 pl-3 pr-8 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary hover:border-outline transition-colors cursor-pointer">
                        <option value="">Hari Ini</option>
                        <option value="7days">7 Hari Terakhir</option>
                        <option value="30days">30 Hari Terakhir</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[20px]">calendar_month</span>
                </div>
            </div>
        </header>

        {{-- Notification List --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-surface-dim overflow-hidden">
            {{-- List Header (Desktop only) --}}
            <div class="hidden md:grid grid-cols-[auto_1fr_auto] gap-md p-md border-b border-surface-dim bg-surface-container text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                <div class="w-12"></div>
                <div>Detail Notifikasi</div>
                <div class="w-48 text-right pr-4">Tindakan</div>
            </div>

            {{-- List Items Container --}}
            <div class="flex flex-col">
                @forelse ($notifications as $notification)
                    <div class="grid grid-cols-1 md:grid-cols-[auto_1fr_auto] gap-sm md:gap-md p-md border-b border-surface-dim hover:bg-surface-container-low transition-all {{ !$notification->is_read ? 'bg-surface-variant/30' : '' }} group">
                        {{-- Icon --}}
                        <div class="flex items-start gap-md">
                            <div class="w-12 h-12 rounded-full {{ $notification->type === 'payment' ? 'bg-secondary-container text-on-secondary-container' : ($notification->type === 'stock' ? 'bg-tertiary-fixed text-on-tertiary-fixed' : ($notification->type === 'return' ? 'bg-error-container text-on-error-container' : 'bg-surface-container text-on-surface-variant')) }} flex items-center justify-center shrink-0 shadow-sm relative">
                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">
                                    @if($notification->type === 'payment')
                                        wallet
                                    @elseif($notification->type === 'stock')
                                        package_2
                                    @elseif($notification->type === 'return')
                                        refresh
                                    @else
                                        notifications
                                    @endif
                                </span>
                                @if(!$notification->is_read)
                                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-primary rounded-full border-2 border-surface-container-lowest"></span>
                                @endif
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="flex flex-col justify-center">
                            <div class="flex items-center gap-xs mb-1">
                                <span class="px-2 py-0.5 rounded-full bg-background text-primary border border-outline-variant font-label-sm text-[10px] uppercase">{{ ucfirst($notification->type ?? 'General') }}</span>
                                <h3 class="font-label-md text-label-md text-on-surface">{{ $notification->title }}</h3>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface mb-2">{{ $notification->message }}</p>
                            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center justify-end gap-2 md:opacity-0 md:group-hover:opacity-100 transition-opacity">
                            @if(!$notification->is_read)
                                <button class="p-2 rounded-full text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors" title="Tandai Sudah Dibaca">
                                    <span class="material-symbols-outlined">mark_email_read</span>
                                </button>
                            @endif
                            <button class="p-2 rounded-full text-brand-gold hover:bg-surface-container transition-colors" title="Tandai Penting">
                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                            </button>
                            <button class="p-2 rounded-full text-on-surface-variant hover:text-error hover:bg-error-container/50 transition-colors" title="Hapus">
                                <span class="material-symbols-outlined">delete</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-lg text-center">
                        <span class="material-symbols-outlined text-[64px] text-outline mb-md block" style="font-variation-settings: 'FILL' 0;">notifications_off</span>
                        <p class="font-body-lg text-body-lg text-on-surface-variant">Tidak ada notifikasi.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-md">
            {{ $notifications->links() }}
        </div>
    </main>
</x-layout.admin>
