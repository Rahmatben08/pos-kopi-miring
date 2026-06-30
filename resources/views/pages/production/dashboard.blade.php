<x-layout.production title="Dashboard Produksi">
    <div class="mb-lg flex justify-between items-end">
        <div>
            <h1 class="font-headline-md text-primary mb-1">Dashboard Produksi</h1>
            <p class="font-body-sm text-on-surface-variant">Pantau status roasting dan ketersediaan stok gudang.</p>
        </div>
    </div>

    {{-- STATS CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-md mb-lg">
        <div class="glass-card p-md">
            <p class="font-label-sm text-on-surface-variant uppercase mb-2">Total Batch Produksi</p>
            <h3 class="font-headline-lg text-primary">{{ $stats['total_batches'] }}</h3>
        </div>
        <div class="glass-card p-md border-t-4 border-t-warning">
            <p class="font-label-sm text-on-surface-variant uppercase mb-2">Batch Sedang Diproses</p>
            <h3 class="font-headline-lg text-warning">{{ $stats['active_batches'] }}</h3>
        </div>
        <div class="glass-card p-md border-t-4 border-t-success">
            <p class="font-label-sm text-on-surface-variant uppercase mb-2">Selesai Hari Ini</p>
            <h3 class="font-headline-lg text-success">{{ $stats['completed_today'] }}</h3>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="glass-card p-md">
        <div class="flex justify-between items-center mb-6">
            <h2 class="font-headline-sm text-primary">Batch Terbaru</h2>
            <a href="{{ route('production.batch') }}" class="text-secondary font-label-md hover:underline">Lihat Semua</a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-variant/30 border-b border-outline-variant/30">
                    <tr class="text-on-surface-variant font-label-sm uppercase">
                        <th class="p-4">Waktu Mulai</th>
                        <th class="p-4">Produk Varian</th>
                        <th class="p-4 text-right">Kuantitas</th>
                        <th class="p-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse($recentBatches as $batch)
                        <tr class="hover:bg-surface-variant/10 transition">
                            <td class="p-4 text-on-surface font-body-sm">{{ $batch->created_at->format('d M, H:i') }}</td>
                            <td class="p-4 font-medium text-primary">
                                {{ $batch->productVariant->product->name ?? 'Produk' }} - {{ $batch->productVariant->weight_grams ?? '' }}g
                            </td>
                            <td class="p-4 text-right font-label-md">{{ $batch->quantity }}</td>
                            <td class="p-4 text-center">
                                @if($batch->status === 'completed')
                                    <span class="inline-flex bg-success/10 text-success px-2.5 py-1 rounded-full text-xs font-medium">Selesai</span>
                                @elseif($batch->status === 'cancelled')
                                    <span class="inline-flex bg-error/10 text-error px-2.5 py-1 rounded-full text-xs font-medium">Batal</span>
                                @else
                                    <span class="inline-flex bg-warning/10 text-warning px-2.5 py-1 rounded-full text-xs font-medium">Diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-on-surface-variant">Belum ada batch produksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout.production>
