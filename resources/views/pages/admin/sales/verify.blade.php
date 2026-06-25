<x-layout.admin title="Verifikasi Penjualan">
    <style>
        .shadow-soft {
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
    </style>

    <div class="max-w-3xl mx-auto">
        {{-- Page Header --}}
        <div class="mb-lg">
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Verifikasi Penjualan</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Detail Transaksi <span class="text-secondary">#TRX-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</span></p>
        </div>

        {{-- Detail Penjualan --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-soft p-6 mb-lg">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Informasi Transaksi</h3>
            <div class="space-y-4">
                <div class="flex justify-between py-3 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Seller</dt>
                    <dd class="font-body-md text-body-md text-primary font-medium">{{ $sale->seller->name }}</dd>
                </div>
                <div class="flex justify-between py-3 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Produk</dt>
                    <dd class="font-body-md text-body-md text-primary">{{ $sale->variant->product->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between py-3 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Varian</dt>
                    <dd class="font-body-md text-body-md text-primary">{{ $sale->variant->weight_grams }}g</dd>
                </div>
                <div class="flex justify-between py-3 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Kuantitas</dt>
                    <dd class="font-body-md text-body-md text-primary">{{ $sale->quantity }} pcs</dd>
                </div>
                <div class="flex justify-between py-3 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Tanggal Penjualan</dt>
                    <dd class="font-body-md text-body-md text-primary">{{ $sale->sale_date->format('d M Y') }}</dd>
                </div>
                <div class="flex justify-between py-3 border-b border-outline-variant/20 bg-accent/5 -mx-6 px-6">
                    <dt class="font-label-md text-label-md text-primary font-bold">Total</dt>
                    <dd class="font-headline-sm text-headline-sm text-accent font-bold">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</dd>
                </div>
                @if ($sale->notes)
                    <div class="py-3">
                        <dt class="font-label-sm text-label-sm text-on-surface-variant mb-2">Catatan</dt>
                        <dd class="font-body-sm text-body-sm text-on-surface bg-surface-container-low p-3 rounded-lg border border-outline-variant">{{ $sale->notes }}</dd>
                    </div>
                @endif
            </div>
        </div>

        {{-- Verification Actions --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-soft p-6">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Konfirmasi Verifikasi</h3>
            
            <div class="bg-success/10 border border-success rounded-lg p-4 mb-6 flex items-start gap-3">
                <span class="material-symbols-outlined text-success text-2xl">info</span>
                <div>
                    <p class="font-label-sm text-success font-bold mb-1">Verifikasi Penjualan</p>
                    <p class="font-body-sm text-on-surface">Dengan menekan tombol di bawah, Anda mengkonfirmasi bahwa penjualan ini valid dan akan diproses ke tahap pembayaran.</p>
                </div>
            </div>

            <form action="{{ route('admin.sales.approve', $sale) }}" method="POST">
                @csrf
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 py-3 bg-success text-white rounded-lg font-label-md hover:bg-success/90 transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        Verifikasi & Bayar
                    </button>
                    <a href="{{ route('admin.sales.index') }}" class="px-6 py-3 bg-surface border border-outline-variant text-primary font-label-md rounded-lg hover:bg-surface-variant transition-colors">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layout.admin>
