<x-layout.production title="Daftar Batch Produksi">
    <div class="mb-lg flex justify-between items-end">
        <div>
            <h2 class="font-headline-md text-primary mb-2">Batch Produksi</h2>
            <p class="font-body-sm text-on-surface-variant">Kelola proses roasting dan produksi barang</p>
        </div>
        <a href="{{ route('production.batch.create') }}" class="bg-primary text-on-primary px-4 py-2 rounded-lg hover:bg-primary/90 transition flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">add</span>
            Catat Batch Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg mb-6 flex items-center gap-3">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <div class="glass-card p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-variant/30 border-b border-outline-variant/30">
                    <tr class="text-on-surface-variant font-label-sm uppercase">
                        <th class="p-4">Tanggal & Waktu</th>
                        <th class="p-4">Produk Varian</th>
                        <th class="p-4 text-right">Kuantitas</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse($batches as $batch)
                        <tr class="hover:bg-surface-variant/10 transition">
                            <td class="p-4 text-on-surface font-body-sm">{{ $batch->created_at->format('d M Y, H:i') }}</td>
                            <td class="p-4 font-medium text-primary">
                                {{ $batch->productVariant->product->name ?? 'Produk' }} - {{ $batch->productVariant->weight_grams ?? '' }}g
                            </td>
                            <td class="p-4 text-right font-label-md">{{ $batch->quantity }}</td>
                            <td class="p-4">
                                @if($batch->status === 'completed')
                                    <span class="inline-flex items-center gap-1 bg-success/10 text-success px-2.5 py-1 rounded-full text-xs font-medium">
                                        <span class="material-symbols-outlined text-[14px]">done_all</span> Selesai
                                    </span>
                                @elseif($batch->status === 'cancelled')
                                    <span class="inline-flex items-center gap-1 bg-error/10 text-error px-2.5 py-1 rounded-full text-xs font-medium">
                                        <span class="material-symbols-outlined text-[14px]">cancel</span> Dibatalkan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-warning/10 text-warning px-2.5 py-1 rounded-full text-xs font-medium">
                                        <span class="material-symbols-outlined text-[14px]">sync</span> Sedang Diproses
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                @if($batch->status === 'in_progress')
                                    <form action="{{ route('production.batch.complete', $batch) }}" method="POST" class="inline" onsubmit="return confirm('Tandai batch ini sebagai selesai? Stok gudang akan bertambah.')">
                                        @csrf
                                        <button type="submit" class="text-xs bg-accent text-on-primary px-3 py-1.5 rounded-lg hover:bg-accent/90 transition shadow-sm">
                                            Selesaikan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-on-surface-variant text-xs italic">Terselesaikan pada {{ $batch->completed_at?->format('d/m/Y') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-on-surface-variant">Belum ada data batch produksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($batches->hasPages())
            <div class="p-4 border-t border-outline-variant/30">
                {{ $batches->links() }}
            </div>
        @endif
    </div>
</x-layout.production>
