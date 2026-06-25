<x-layout.seller title="Evaluasi Kinerja">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-md mb-lg">
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Pendapatan Bulan Ini</p>
            <p class="font-headline-sm text-headline-sm text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </x-card>
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Jumlah Transaksi</p>
            <p class="font-headline-sm text-headline-sm text-primary">{{ $totalTransactions }}</p>
        </x-card>
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Rata-rata per Transaksi</p>
            <p class="font-headline-sm text-headline-sm text-primary">Rp {{ $totalTransactions > 0 ? number_format($totalRevenue / $totalTransactions, 0, ',', '.') : 0 }}</p>
        </x-card>
    </div>

    <x-card>
        <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Penjualan per Bulan</h2>
        <div class="space-y-sm">
            @forelse ($monthlySales as $month)
                <div class="flex items-center gap-sm">
                    <span class="font-label-sm text-label-sm text-on-surface-variant w-16">{{ \Carbon\Carbon::createFromFormat('n', $month->month)->format('M') }}</span>
                    <div class="flex-1 h-6 bg-surface-container rounded-full overflow-hidden">
                        <div
                            class="h-full bg-brand-accent rounded-full"
                            style="width: {{ $monthlySales->max('total') > 0 ? ($month->total / $monthlySales->max('total')) * 100 : 0 }}%"
                        ></div>
                    </div>
                    <span class="font-label-sm text-label-sm w-24 text-right">Rp {{ number_format($month->total, 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-md">Belum ada data penjualan.</p>
            @endforelse
        </div>
    </x-card>
</x-layout.seller>
