<x-layout.admin title="Verifikasi Penjualan">
    <div class="max-w-2xl">
        <x-card class="mb-md">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-md">Detail Penjualan</h3>
            <dl class="space-y-sm">
                <div class="flex justify-between py-2 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Seller</dt>
                    <dd class="font-body-sm text-body-sm">{{ $sale->seller->name }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Produk</dt>
                    <dd class="font-body-sm text-body-sm">{{ $sale->variant->product->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Varian</dt>
                    <dd class="font-body-sm text-body-sm">{{ $sale->variant->weight_grams }}g</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Kuantitas</dt>
                    <dd class="font-body-sm text-body-sm">{{ $sale->quantity }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Total</dt>
                    <dd class="font-label-md text-label-md text-brand-accent">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Tanggal</dt>
                    <dd class="font-body-sm text-body-sm">{{ $sale->sale_date->format('d M Y') }}</dd>
                </div>
                @if ($sale->notes)
                    <div class="flex justify-between py-2">
                        <dt class="font-label-sm text-label-sm text-on-surface-variant">Catatan</dt>
                        <dd class="font-body-sm text-body-sm text-right">{{ $sale->notes }}</dd>
                    </div>
                @endif
            </dl>
        </x-card>

        <form action="{{ route('admin.sales.approve', $sale) }}" method="POST">
            @csrf
            <x-card>
                <div class="flex gap-sm">
                    <x-ui.button variant="success" type="submit" class="flex-1">
                        <x-icon name="check_circle" class="text-[18px]" :filled="true" />
                        Verifikasi & Bayar
                    </x-ui.button>
                    <x-ui.button variant="ghost" :tag="'a'" :href="route('admin.sales.index')">Kembali</x-ui.button>
                </div>
            </x-card>
        </form>
    </div>
</x-layout.admin>
