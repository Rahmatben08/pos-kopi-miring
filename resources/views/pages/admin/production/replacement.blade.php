<x-layout.admin title="Kopi Pengganti">
    <main class="flex-1 md:ml-64 h-screen overflow-y-auto w-full">
        <div class="max-w-[1200px] mx-auto px-margin-mobile md:px-margin-desktop py-lg pb-xl">
            <header class="mb-xl">
                <h2 class="font-display-lg-mobile md:font-display-lg text-primary tracking-tight">Status Penggantian Kopi</h2>
                <p class="font-body-md text-on-surface-variant mt-2">Daftar permintaan kopi pengganti ke Tim Produksi.</p>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-lg">
                <div class="bg-white rounded-xl shadow-sm p-6 border border-outline-variant/30">
                    <h3 class="font-headline-md text-primary mb-4">Sedang Diproses</h3>
                    @forelse($pendingRequests as $request)
                        <div class="mb-4 p-4 border border-outline-variant rounded-lg flex justify-between items-center bg-surface-variant/10">
                            <div>
                                <span class="text-xs text-outline font-bold">REQ-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</span>
                                <h4 class="font-medium text-on-surface mt-1">{{ $request->productVariant->product->name ?? 'Produk' }}</h4>
                                <p class="text-sm text-on-surface-variant">Qty: {{ $request->quantity }} pcs</p>
                            </div>
                            <span class="bg-warning/10 text-warning px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Pending</span>
                        </div>
                    @empty
                        <div class="text-center py-8 text-on-surface-variant">Tidak ada permintaan yang sedang diproses.</div>
                    @endforelse
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border border-outline-variant/30">
                    <h3 class="font-headline-md text-primary mb-4">Selesai</h3>
                    @forelse($completedRequests as $request)
                        <div class="mb-4 p-4 border border-outline-variant rounded-lg flex justify-between items-center bg-surface-variant/10">
                            <div>
                                <span class="text-xs text-outline font-bold">REQ-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</span>
                                <h4 class="font-medium text-on-surface mt-1">{{ $request->productVariant->product->name ?? 'Produk' }}</h4>
                                <p class="text-sm text-on-surface-variant">Qty: {{ $request->quantity }} pcs</p>
                            </div>
                            <span class="bg-success/10 text-success px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Selesai</span>
                        </div>
                    @empty
                        <div class="text-center py-8 text-on-surface-variant">Belum ada riwayat penggantian.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</x-layout.admin>
