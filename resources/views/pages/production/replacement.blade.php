<x-layout.production title="Kopi Pengganti">
    <div class="mb-lg flex justify-between items-end">
        <div>
            <h2 class="font-headline-md text-primary mb-2">Kopi Pengganti</h2>
            <p class="font-body-sm text-on-surface-variant">Daftar permintaan kopi pengganti dari retur barang rusak.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg mb-6 flex items-center gap-3">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <div class="glass-card p-0 overflow-hidden mb-lg">
        <div class="p-4 border-b border-outline-variant/30 flex justify-between items-center bg-surface-variant/10">
            <h3 class="font-headline-sm text-primary">Permintaan Baru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-variant/30 border-b border-outline-variant/30">
                    <tr class="text-on-surface-variant font-label-sm uppercase">
                        <th class="p-4">ID</th>
                        <th class="p-4">Produk Varian</th>
                        <th class="p-4 text-right">Kuantitas</th>
                        <th class="p-4">Alasan</th>
                        <th class="p-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse($pendingRequests as $request)
                        <tr class="hover:bg-surface-variant/10 transition">
                            <td class="p-4 text-on-surface font-body-sm">REQ-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="p-4 font-medium text-primary">
                                {{ $request->productVariant->product->name ?? 'Produk' }} - {{ $request->productVariant->weight_grams ?? '' }}g
                            </td>
                            <td class="p-4 text-right font-label-md">{{ $request->quantity }}</td>
                            <td class="p-4 text-on-surface-variant text-sm">{{ $request->reason }}</td>
                            <td class="p-4 text-center">
                                <span class="inline-flex bg-warning/10 text-warning px-2.5 py-1 rounded-full text-xs font-medium">Pending</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-on-surface-variant">Belum ada permintaan kopi pengganti yang tertunda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="glass-card p-0 overflow-hidden">
        <div class="p-4 border-b border-outline-variant/30 flex justify-between items-center bg-surface-variant/10">
            <h3 class="font-headline-sm text-primary">Riwayat Selesai</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-variant/30 border-b border-outline-variant/30">
                    <tr class="text-on-surface-variant font-label-sm uppercase">
                        <th class="p-4">ID</th>
                        <th class="p-4">Produk Varian</th>
                        <th class="p-4 text-right">Kuantitas</th>
                        <th class="p-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse($completedRequests as $request)
                        <tr class="hover:bg-surface-variant/10 transition">
                            <td class="p-4 text-on-surface font-body-sm">REQ-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="p-4 font-medium text-primary">
                                {{ $request->productVariant->product->name ?? 'Produk' }} - {{ $request->productVariant->weight_grams ?? '' }}g
                            </td>
                            <td class="p-4 text-right font-label-md">{{ $request->quantity }}</td>
                            <td class="p-4 text-center">
                                <span class="inline-flex bg-success/10 text-success px-2.5 py-1 rounded-full text-xs font-medium">Selesai</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-on-surface-variant">Belum ada riwayat penggantian selesai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout.production>
