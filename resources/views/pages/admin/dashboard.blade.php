<x-layout.admin title="Dashboard">
    <main class="flex-1 p-margin-mobile md:p-margin-desktop bg-background max-w-container-max mx-auto w-full">
        {{-- Page Header --}}
        <div class="mb-lg">
            <h2 class="font-headline-md text-headline-md text-primary mb-xs">Operasional Dashboard</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        {{-- ALERT PANEL --}}
        <section aria-label="Urgent Notifications" class="mb-lg">
            <div class="flex gap-md overflow-x-auto pb-sm snap-x">
                {{-- Alert Card 1 --}}
                <div class="min-w-[300px] shrink-0 bg-surface rounded-xl p-md shadow-level-1 border border-error-container flex flex-col justify-between snap-start transition-shadow duration-300 hover:shadow-level-2">
                    <div class="flex items-start gap-sm mb-md">
                        <span class="material-symbols-outlined text-error" style="font-variation-settings: 'FILL' 1;">error</span>
                        <div>
                            <h3 class="font-label-md text-label-md text-on-surface">{{ $stats['pending_payments'] ?? 5 }} bukti transfer menunggu verifikasi</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">10m ago</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.sales.index') }}" class="bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md py-2 px-md rounded-lg transition-colors self-start text-center inline-block">Tangani</a>
                </div>

                {{-- Alert Card 2 --}}
                <div class="min-w-[300px] shrink-0 bg-surface rounded-xl p-md shadow-level-1 border border-brand-gold/20 flex flex-col justify-between snap-start transition-shadow duration-300 hover:shadow-level-2">
                    <div class="flex items-start gap-sm mb-md">
                        <span class="material-symbols-outlined text-brand-gold" style="font-variation-settings: 'FILL' 1;">warning</span>
                        <div>
                            <h3 class="font-label-md text-label-md text-on-surface">{{ $stats['pending_returns'] ?? 2 }} retur barang belum diverifikasi</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">45m ago</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.returns.index') }}" class="bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md py-2 px-md rounded-lg transition-colors self-start text-center inline-block">Tangani</a>
                </div>

                {{-- Alert Card 3 --}}
                <div class="min-w-[300px] shrink-0 bg-surface rounded-xl p-md shadow-level-1 border border-secondary-container flex flex-col justify-between snap-start transition-shadow duration-300 hover:shadow-level-2">
                    <div class="flex items-start gap-sm mb-md">
                        <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        <div>
                            <h3 class="font-label-md text-label-md text-on-surface">Produksi batch #045 siap diverifikasi</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">2h ago</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.production.batch') }}" class="bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md py-2 px-md rounded-lg transition-colors self-start text-center inline-block">Tangani</a>
                </div>
            </div>
        </section>

        {{-- STAT CARDS ROW --}}
        <section aria-label="Key Statistics" class="mb-xl">
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-md">
                {{-- Stat 1 --}}
                <div class="bg-surface rounded-xl p-md shadow-level-1 flex flex-col justify-center">
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-sm uppercase tracking-wider">Transfer Menunggu Verif</p>
                    <p class="font-headline-md text-headline-md text-brand-gold font-bold">{{ $stats['pending_payments'] ?? 5 }}</p>
                </div>

                {{-- Stat 2 --}}
                <div class="bg-surface rounded-xl p-md shadow-level-1 flex flex-col justify-center">
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-sm uppercase tracking-wider">Total Produk</p>
                    <p class="font-headline-md text-headline-md text-primary font-bold">{{ $stats['total_products'] }}</p>
                </div>

                {{-- Stat 3 --}}
                <div class="bg-surface rounded-xl p-md shadow-level-1 flex flex-col justify-center">
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-sm uppercase tracking-wider">Total Penjualan</p>
                    <p class="font-headline-md text-headline-md text-primary font-bold">{{ $stats['total_sales'] }}</p>
                </div>

                {{-- Stat 4 --}}
                <div class="bg-surface rounded-xl p-md shadow-level-1 flex flex-col justify-center">
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-sm uppercase tracking-wider">Seller Aktif</p>
                    <p class="font-headline-md text-headline-md text-primary font-bold">{{ $stats['total_sellers'] }}</p>
                </div>

                {{-- Stat 5 --}}
                <div class="bg-surface rounded-xl p-md shadow-level-1 flex flex-col justify-center">
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-sm uppercase tracking-wider">Retur Pending</p>
                    <p class="font-headline-md text-headline-md text-warning font-bold">{{ $stats['pending_returns'] }}</p>
                </div>
            </div>
        </section>

        {{-- Recent Sales & Notifications --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-md">
            <div class="lg:col-span-2">
                <x-card>
                    <div class="flex items-center justify-between mb-md">
                        <h2 class="font-headline-sm text-headline-sm text-primary">Penjualan Terbaru</h2>
                        <a href="{{ route('admin.sales.index') }}" class="font-label-sm text-label-sm text-brand-gold hover:underline">Lihat Semua</a>
                    </div>
                    <div class="space-y-sm">
                        @forelse ($recentSales as $sale)
                            <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors">
                                <div class="flex items-center gap-sm">
                                    <div class="w-10 h-10 rounded-lg bg-brand-gold/10 flex items-center justify-center">
                                        <x-icon name="shopping_bag" class="text-[20px] text-brand-gold" />
                                    </div>
                                    <div>
                                        <p class="font-label-md text-label-md">{{ $sale->details->count() }} Item ({{ $sale->details->sum('quantity') }} qty)</p>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $sale->seller->name }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-label-md text-label-md text-brand-gold">+Rp {{ number_format($sale->total_price, 0, ',', '.') }}</p>
                                    <x-ui.badge :variant="$sale->status->value === 'paid' ? 'success' : 'warning'" size="sm">{{ $sale->status->value }}</x-ui.badge>
                                </div>
                            </div>
                        @empty
                            <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-md">Belum ada penjualan.</p>
                        @endforelse
                    </div>
                </x-card>
            </div>

            <div>
                <x-card>
                    <div class="flex items-center justify-between mb-md">
                        <h2 class="font-headline-sm text-headline-sm text-primary">Notifikasi</h2>
                        <a href="{{ route('admin.notifications.index') }}" class="font-label-sm text-label-sm text-brand-gold hover:underline">Semua</a>
                    </div>
                    <div class="space-y-sm">
                        @forelse ($notifications as $notification)
                            <div class="p-3 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors">
                                <p class="font-label-sm text-label-sm">{{ $notification->title }}</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ Str::limit($notification->message, 60) }}</p>
                            </div>
                        @empty
                            <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-md">Tidak ada notifikasi baru.</p>
                        @endforelse
                    </div>
                </x-card>
            </div>
        </div>
    </main>
</x-layout.admin>
