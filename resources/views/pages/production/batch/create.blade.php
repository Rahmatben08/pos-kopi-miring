<x-layout.production title="Buat Batch Produksi">
    <div class="mb-lg">
        <a href="{{ route('production.batch') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-1 font-body-sm mb-4 inline-flex">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Kembali ke Daftar
        </a>
        <h2 class="font-headline-md text-primary mb-2">Input Batch Produksi Baru</h2>
        <p class="font-body-sm text-on-surface-variant">Catat hasil roasting baru. Stok akan bertambah setelah batch diselesaikan.</p>
    </div>

    <div class="glass-card p-6 max-w-2xl">
        <form action="{{ route('production.batch.store') }}" method="POST" class="space-y-6">
            @csrf

            <x-ui.select
                name="variant_id"
                label="Pilih Varian Produk"
                :options="$variants->map(fn($v) => ['value' => $v->id, 'label' => ($v->product->name ?? 'Produk') . ' - ' . $v->weight_grams . 'g (Stok Saat Ini: ' . $v->stock_quantity . ')'])->toArray()"
                required
            />

            <x-ui.input
                name="quantity"
                type="number"
                label="Jumlah Produksi (pcs)"
                required
                min="1"
            />

            <div class="flex flex-col gap-1">
                <label class="font-label-md text-on-surface">Catatan Batch (Opsional)</label>
                <textarea name="notes" rows="3" class="px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-accent focus:ring-1 focus:ring-accent/30 transition-colors font-body-sm" placeholder="Profil roasting, suhu, dll..."></textarea>
            </div>

            <div class="pt-4 flex justify-end">
                <x-ui.button variant="primary" type="submit">
                    Simpan Batch
                </x-ui.button>
            </div>
        </form>
    </div>
</x-layout.production>
