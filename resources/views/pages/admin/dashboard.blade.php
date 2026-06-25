<x-layout.admin title="Dashboard">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md mb-lg">
        <x-card padding="md">
            <div class="flex items-center gap-sm">
                <div class="w-12 h-12 rounded-lg bg-brand-accent/10 flex items-center justify-center">
                    <x-icon name="inventory" class="text-[24px] text-brand-accent" :filled="true" />
                </div>
                <div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Total Produk</p>
                    <p class="font-headline-sm text-headline-sm text-primary">{{ $stats['total_products'] }}</p>
                </div>
            </div>
        </x-card>
        <x-card padding="md">
            <div class="flex items-center gap-sm">
                <div class="w-12 h-12 rounded-lg bg-success/10 flex items-center justify-center">
                    <x-icon name="shopping_cart" class="text-[24px] text-success" :filled="true" />
                </div>
                <div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Total Penjualan</p>
                    <p class="font-headline-sm text-headline-sm text-primary">{{ $stats['total_sales'] }}</p>
                </div>
            </div>
        </x-card>
        <x-card padding="md">
            <div class="flex items-center gap-sm">
                <div class="w-12 h-12 rounded-lg bg-primary-container/30 flex items-center justify-center">
                    <x-icon name="store" class="text-[24px] text-primary-container" :filled="true" />
                </div>
                <div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Seller Aktif</p>
                    <p class="font-headline-sm text-headline-sm text-primary">{{ $stats['total_sellers'] }}</p>
                </div>
            </div>
        </x-card>
        <x-card padding="md">
            <div class="flex items-center gap-sm">
                <div class="w-12 h-12 rounded-lg bg-warning/10 flex items-center justify-center">
                    <x-icon name="pending_actions" class="text-[24px] text-warning" :filled="true" />
                </div>
                <div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Retur Pending</p>
                    <p class="font-headline-sm text-headline-sm text-primary">{{ $stats['pending_returns'] }}</p>
                </div>
            </div>
        </x-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-md">
        <div class="lg:col-span-2">
            <x-card>
                <div class="flex items-center justify-between mb-md">
                    <h2 class="font-headline-sm text-headline-sm text-primary">Penjualan Terbaru</h2>
                    <a href="{{ route('admin.sales.index') }}" class="font-label-sm text-label-sm text-brand-accent hover:underline">Lihat Semua</a>
                </div>
                <div class="space-y-sm">
                    @forelse ($recentSales as $sale)
                        <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low">
                            <div class="flex items-center gap-sm">
                                <div class="w-10 h-10 rounded-lg bg-brand-accent/10 flex items-center justify-center">
                                    <x-icon name="shopping_bag" class="text-[20px] text-brand-accent" />
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md">{{ $sale->variant->product->name ?? 'Produk' }}</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $sale->seller->name }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-label-md text-label-md text-brand-accent">+Rp {{ number_format($sale->total_price, 0, ',', '.') }}</p>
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
                    <a href="{{ route('admin.notifications.index') }}" class="font-label-sm text-label-sm text-brand-accent hover:underline">Semua</a>
                </div>
                <div class="space-y-sm">
                    @forelse ($notifications as $notification)
                        <div class="p-3 rounded-lg bg-surface-container-low">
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
</x-layout.admin>
