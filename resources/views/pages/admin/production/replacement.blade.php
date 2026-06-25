<x-layout.admin title="Kopi Pengganti">
    <div class="max-w-2xl">
        <x-card>
            <h3 class="font-headline-sm text-headline-sm text-primary mb-md">Request Penggantian Kopi</h3>
            <form action="#" method="POST" class="space-y-md">
                @csrf
                <x-ui.select
                    name="product_id"
                    label="Produk Pengganti"
                    :options="$products->pluck('name', 'id')->toArray()"
                    placeholder="Pilih produk pengganti..."
                    required
                />
                <x-ui.input name="quantity" label="Jumlah" type="number" placeholder="100" required />
                <x-ui.input name="reason" label="Alasan Penggantian" placeholder="Alasan..." required />
                <div class="flex justify-end gap-sm">
                    <x-ui.button variant="ghost" :tag="'a'" :href="route('admin.dashboard')">Batal</x-ui.button>
                    <x-ui.button variant="primary" type="submit">Ajukan Penggantian</x-ui.button>
                </div>
            </form>
        </x-card>
    </div>
</x-layout.admin>
