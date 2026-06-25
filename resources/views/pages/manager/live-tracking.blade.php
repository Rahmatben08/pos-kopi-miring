<x-layout.admin title="Live Sales Tracking">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-md mb-lg">
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Total Hari Ini</p>
            <p class="font-headline-sm text-headline-sm text-primary">Rp {{ number_format($totalToday, 0, ',', '.') }}</p>
        </x-card>
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Transaksi Hari Ini</p>
            <p class="font-headline-sm text-headline-sm text-primary">{{ $transactionCount }}</p>
        </x-card>
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Rata-rata per Transaksi</p>
            <p class="font-headline-sm text-headline-sm text-primary">Rp {{ $transactionCount > 0 ? number_format($totalToday / $transactionCount, 0, ',', '.') : 0 }}</p>
        </x-card>
    </div>

    <x-card>
        <div class="flex items-center justify-between mb-md">
            <h2 class="font-headline-sm text-headline-sm text-primary">Penjualan Hari Ini</h2>
            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ now()->format('d M Y') }}</span>
        </div>
        <div class="space-y-sm">
            @forelse ($todaySales as $sale)
                <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low">
                    <div class="flex items-center gap-sm">
                        <div class="w-10 h-10 rounded-lg bg-brand-accent/10 flex items-center justify-center">
                            <x-icon name="shopping_bag" class="text-[20px] text-brand-accent" />
                        </div>
                        <div>
                            <p class="font-label-md text-label-md">{{ $sale->seller->name }}</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $sale->variant->product->name ?? '-' }} ({{ $sale->variant->weight_grams }}g)</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-label-md text-label-md text-brand-accent">+Rp {{ number_format($sale->total_price, 0, ',', '.') }}</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $sale->created_at->format('H:i') }}</p>
                    </div>
                </div>
            @empty
                <div class="text-center py-xl">
                    <span class="material-symbols-outlined text-[48px] text-outline mb-sm" style="font-variation-settings: 'FILL' 0;">receipt_long</span>
                    <p class="font-body-md text-body-md text-on-surface-variant">Belum ada penjualan hari ini.</p>
                </div>
            @endforelse
        </div>
    </x-card>
</x-layout.admin>
