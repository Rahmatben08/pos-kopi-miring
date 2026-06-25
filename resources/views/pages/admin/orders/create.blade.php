<x-layout.admin title="Surat Order">
    <div class="max-w-2xl">
        <form action="{{ route('admin.orders.store') }}" method="POST" class="space-y-md">
            @csrf
            <x-card>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-md">Buat Surat Order</h3>
                <div class="space-y-md">
                    <x-ui.select
                        name="seller_id"
                        label="Seller"
                        :options="$users->pluck('name', 'id')->toArray()"
                        placeholder="Pilih seller..."
                        required
                    />
                    <x-ui.select
                        name="variant_id"
                        label="Produk"
                        :options="$products->flatMap(fn($p) => $p->variants->pluck('weight_grams', 'id'))->toArray()"
                        placeholder="Pilih produk..."
                        required
                    />
                    <x-ui.input name="quantity" label="Kuantitas" type="number" placeholder="100" required />
                    <x-ui.input name="notes" label="Catatan" placeholder="Catatan tambahan..." />
                </div>
            </x-card>

            <div class="flex justify-end gap-sm">
                <x-ui.button variant="ghost" :tag="'a'" :href="route('admin.dashboard')">Batal</x-ui.button>
                <x-ui.button variant="primary" type="submit">Buat Order</x-ui.button>
            </div>
        </form>
    </div>
</x-layout.admin>
