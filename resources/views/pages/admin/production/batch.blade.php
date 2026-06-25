<x-layout.admin title="Batch Produksi">
    <div class="max-w-2xl">
        <x-card>
            <h3 class="font-headline-sm text-headline-sm text-primary mb-md">Input Batch Produksi Baru</h3>
            <form action="#" method="POST" class="space-y-md">
                @csrf
                <x-ui.select
                    name="product_id"
                    label="Produk"
                    :options="$products->pluck('name', 'id')->toArray()"
                    placeholder="Pilih produk..."
                    required
                />
                <x-ui.input name="quantity" label="Jumlah Produksi" type="number" placeholder="500" required />
                <x-ui.input name="production_date" label="Tanggal Produksi" type="date" required />
                <x-ui.input name="notes" label="Catatan" placeholder="Catatan batch..." />
                <div class="flex justify-end gap-sm">
                    <x-ui.button variant="ghost" :tag="'a'" :href="route('admin.dashboard')">Batal</x-ui.button>
                    <x-ui.button variant="primary" type="submit">Simpan Batch</x-ui.button>
                </div>
            </form>
        </x-card>
    </div>
</x-layout.admin>
