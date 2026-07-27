<x-layout.seller title="Status Retur">
    <style>
        .shadow-level-1 { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .shadow-level-2 { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
    </style>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-lg gap-sm">
        <div>
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Status Retur Barang</h2>
            <p class="font-body-sm text-on-surface-variant">Pantau status pengajuan retur Anda</p>
        </div>
        <a href="{{ route('seller.returns.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm w-full sm:w-auto justify-center">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Ajukan Retur Baru
        </a>
    </div>

    {{-- Returns Table --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 overflow-hidden mb-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-surface-container border-b border-outline-variant font-label-sm text-label-sm text-on-surface uppercase tracking-wider">
                        <th class="py-4 px-6 font-semibold">Tanggal</th>
                        <th class="py-4 px-6 font-semibold">Produk</th>
                        <th class="py-4 px-6 font-semibold text-center">Qty</th>
                        <th class="py-4 px-6 font-semibold">Alasan</th>
                        <th class="py-4 px-6 font-semibold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="font-body-sm text-body-sm divide-y divide-outline-variant/30">
                    @forelse ($returns as $return)
                        <tr class="hover:bg-surface-container/50 transition-colors">
                            <td class="py-4 px-6 text-on-surface">{{ $return->created_at->format('d M Y') }}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-surface-variant rounded-lg flex items-center justify-center">
                                        <span class="material-symbols-outlined text-secondary text-[20px]">inventory_2</span>
                                    </div>
                                    <div>
                                        <p class="font-label-md text-label-md text-primary">{{ $return->variant->product->name ?? '-' }}</p>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $return->variant->weight_grams ?? 0 }}g</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center font-medium">{{ $return->quantity }}</td>
                            <td class="py-4 px-6 text-on-surface-variant">{{ Str::limit($return->reason, 40) }}</td>
                            <td class="py-4 px-6 text-center">
                                @if($return->status->value === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FEF7E0] text-[#B06000] border border-[#FEEFC3]">
                                        <span class="material-symbols-outlined text-[14px] mr-1">schedule</span>
                                        Menunggu
                                    </span>
                                @elseif($return->status->value === 'approved')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#e6f4ea] text-[#137333] border border-[#ceead6]">
                                        <span class="material-symbols-outlined text-[14px] mr-1">check_circle</span>
                                        Disetujui
                                    </span>
                                @elseif($return->status->value === 'rejected')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-error-container text-on-error-container border border-error/30">
                                        <span class="material-symbols-outlined text-[14px] mr-1">cancel</span>
                                        Ditolak
                                    </span>
                                @elseif($return->status->value === 'shipped')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-surface-container text-on-surface-variant border border-outline">
                                        <span class="material-symbols-outlined text-[14px] mr-1">local_shipping</span>
                                        Dikirim
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">assignment_return</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada pengajuan retur.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($returns->hasPages())
            <div class="px-6 py-4 border-t border-outline-variant/30 bg-surface-container-lowest">
                {{ $returns->links() }}
            </div>
        @endif
    </div>
</x-layout.seller>
