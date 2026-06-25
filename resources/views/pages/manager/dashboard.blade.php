<x-layout.admin title="Dashboard Eksekutif">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md mb-lg">
        <x-card padding="md">
            <div class="flex items-center gap-sm">
                <div class="w-12 h-12 rounded-lg bg-brand-accent/10 flex items-center justify-center">
                    <x-icon name="monitoring" class="text-[24px] text-brand-accent" :filled="true" />
                </div>
                <div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Total Revenue</p>
                    <p class="font-headline-sm text-headline-sm text-primary">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                </div>
            </div>
        </x-card>
        <x-card padding="md">
            <div class="flex items-center gap-sm">
                <div class="w-12 h-12 rounded-lg bg-success/10 flex items-center justify-center">
                    <x-icon name="store" class="text-[24px] text-success" :filled="true" />
                </div>
                <div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Seller Aktif</p>
                    <p class="font-headline-sm text-headline-sm text-primary">{{ $stats['total_sellers'] }}</p>
                </div>
            </div>
        </x-card>
        <x-card padding="md">
            <div class="flex items-center gap-sm">
                <div class="w-12 h-12 rounded-lg bg-primary-container/30 flex items-center justify-center">
                    <x-icon name="inventory" class="text-[24px] text-primary-container" :filled="true" />
                </div>
                <div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Produk Aktif</p>
                    <p class="font-headline-sm text-headline-sm text-primary">{{ $stats['total_products'] }}</p>
                </div>
            </div>
        </x-card>
        <x-card padding="md">
            <div class="flex items-center gap-sm">
                <div class="w-12 h-12 rounded-lg bg-warning/10 flex items-center justify-center">
                    <x-icon name="trending_up" class="text-[24px] text-warning" :filled="true" />
                </div>
                <div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Revenue Bulan Ini</p>
                    <p class="font-headline-sm text-headline-sm text-primary">Rp {{ number_format($stats['monthly_revenue'], 0, ',', '.') }}</p>
                </div>
            </div>
        </x-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-md">
        <x-card>
            <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Top Seller Bulan Ini</h2>
            <div class="space-y-sm">
                @forelse ($topSellers as $index => $seller)
                    <div class="flex items-center gap-sm p-3 rounded-lg bg-surface-container-low">
                        <div class="w-8 h-8 rounded-full bg-brand-accent/10 flex items-center justify-center font-label-sm text-label-sm text-brand-accent">
                            {{ $index + 1 }}
                        </div>
                        <div class="flex-1">
                            <p class="font-label-md text-label-md">{{ $seller->name }}</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $seller->sales_count }} transaksi</p>
                        </div>
                    </div>
                @empty
                    <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-md">Belum ada data seller.</p>
                @endforelse
            </div>
        </x-card>

        <x-card>
            <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Penjualan Terbaru</h2>
            <div class="space-y-sm">
                @forelse ($recentSales as $sale)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low">
                        <div>
                            <p class="font-label-md text-label-md">{{ $sale->seller->name }}</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $sale->variant->product->name ?? '-' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-label-md text-label-md text-brand-accent">+Rp {{ number_format($sale->total_price, 0, ',', '.') }}</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $sale->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-md">Belum ada penjualan.</p>
                @endforelse
            </div>
        </x-card>
    </div>
</x-layout.admin>
