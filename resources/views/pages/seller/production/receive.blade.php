<x-layout.seller title="Serah Terima Produksi">
    <style>
        .shadow-level-1 { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .shadow-level-2 { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
    </style>

    {{-- Page Header --}}
    <div class="mb-lg">
        <h2 class="font-headline-md text-headline-md text-primary mb-2">Serah Terima Produksi</h2>
        <p class="font-body-sm text-on-surface-variant">Kelola penerimaan batch produksi dari tim produksi</p>
    </div>

    {{-- Received Batches --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 p-md mb-lg">
        <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
            <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1;">inventory</span>
            <h3 class="font-headline-sm text-headline-sm text-primary">Batch Produksi Diterima</h3>
        </div>
        <div class="space-y-sm">
            @forelse ($receivedBatches as $batch)
                <div class="p-4 rounded-lg border border-outline-variant/30 hover:border-accent/50 hover:bg-surface-container-low/50 transition-all">
                    <div class="flex flex-wrap items-center justify-between mb-sm gap-sm">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-10 h-10 bg-surface-container rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-secondary">coffee_maker</span>
                            </div>
                            <div class="min-w-0">
                                <p class="font-label-md text-label-md text-primary truncate">{{ $batch->details->count() }} Macam Produk</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Total: {{ $batch->details->sum('quantity') }} qty</p>
                            </div>
                        </div>
                        @if($batch->status->value === 'paid')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium flex-shrink-0 bg-[#e6f4ea] text-[#137333] border border-[#ceead6]">
                                <span class="material-symbols-outlined text-[14px] mr-1">check_circle</span>
                                Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium flex-shrink-0 bg-[#FEF7E0] text-[#B06000] border border-[#FEEFC3]">
                                <span class="material-symbols-outlined text-[14px] mr-1">schedule</span>
                                Menunggu
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                        <p class="font-body-sm text-body-sm">{{ $batch->sale_date->format('d M Y') }}</p>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-outline text-5xl mb-4 block">inventory_2</span>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada batch produksi.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Receive Form --}}
    <form action="{{ route('seller.production.receive.store') }}" method="POST">
        @csrf
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 p-md">
            <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1;">assignment</span>
                <h3 class="font-headline-sm text-headline-sm text-primary">Catat Serah Terima</h3>
            </div>
            <div class="space-y-md">
                <x-ui.select
                    name="sale_id"
                    label="Batch"
                    :options="$receivedBatches->pluck('id', 'id')->toArray()"
                    placeholder="Pilih batch..."
                    required
                />
                <x-ui.input name="notes" label="Catatan" placeholder="Catatan serah terima..." />
            </div>
            <div class="flex justify-end mt-md">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    Catat Serah Terima
                </button>
            </div>
        </div>
    </form>
</x-layout.seller>
