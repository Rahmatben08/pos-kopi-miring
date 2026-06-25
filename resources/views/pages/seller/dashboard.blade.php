<x-layout.seller title="Dashboard">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-md mb-lg">
        <x-card padding="md">
            <div class="w-10 h-10 rounded-lg bg-brand-accent/10 flex items-center justify-center mb-sm">
                <x-icon name="shopping_bag" class="text-[20px] text-brand-accent" :filled="true" />
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Total Penjualan</p>
            <p class="font-headline-sm text-headline-sm text-primary">{{ $stats['total_sales'] }}</p>
        </x-card>
        <x-card padding="md">
            <div class="w-10 h-10 rounded-lg bg-success/10 flex items-center justify-center mb-sm">
                <x-icon name="payments" class="text-[20px] text-success" :filled="true" />
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Pendapatan</p>
            <p class="font-headline-sm text-headline-sm text-primary">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
        </x-card>
        <x-card padding="md">
            <div class="w-10 h-10 rounded-lg bg-warning/10 flex items-center justify-center mb-sm">
                <x-icon name="pending_actions" class="text-[20px] text-warning" :filled="true" />
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Retur Pending</p>
            <p class="font-headline-sm text-headline-sm text-primary">{{ $stats['pending_returns'] }}</p>
        </x-card>
        <x-card padding="md">
            <div class="w-10 h-10 rounded-lg bg-error/10 flex items-center justify-center mb-sm">
                <x-icon name="warning" class="text-[20px] text-error" :filled="true" />
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Stok Menipis</p>
            <p class="font-headline-sm text-headline-sm text-primary">{{ $stats['low_stock'] }}</p>
        </x-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-md">
        <div class="lg:col-span-2">
            <x-card>
                <div class="flex items-center justify-between mb-md">
                    <h2 class="font-headline-sm text-headline-sm text-primary">Penjualan Terbaru</h2>
                    <a href="{{ route('seller.sales.history') }}" class="font-label-sm text-label-sm text-brand-accent hover:underline">Lihat Semua</a>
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
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $sale->quantity }} x Rp {{ number_format($sale->variant->selling_price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-label-md text-label-md text-brand-accent">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</p>
                                <x-ui.badge :variant="$sale->status->value === 'paid' ? 'success' : 'warning'" size="sm">{{ $sale->status->value }}</x-ui.badge>
                            </div>
                        </div>
                    @empty
                        <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-md">Belum ada penjualan. <a href="{{ route('seller.sales.create') }}" class="text-brand-accent hover:underline">Catat penjualan pertama</a></p>
                    @endforelse
                </div>
            </x-card>
        </div>

        <div>
            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Aksi Cepat</h2>
                <div class="space-y-sm">
                    <x-ui.button :tag="'a'" :href="route('seller.sales.create')" variant="primary" class="w-full">
                        <x-icon name="add_shopping_cart" class="text-[18px]" />
                        Input Penjualan
                    </x-ui.button>
                    <x-ui.button :tag="'a'" :href="route('seller.returns.create')" variant="outline" class="w-full">
                        <x-icon name="assignment_return" class="text-[18px]" />
                        Input Retur
                    </x-ui.button>
                    <x-ui.button :tag="'a'" :href="route('seller.stock.index')" variant="ghost" class="w-full">
                        <x-icon name="inventory_2" class="text-[18px]" />
                        Lihat Stok
                    </x-ui.button>
                </div>
            </x-card>
        </div>
    </div>
</x-layout.seller>
