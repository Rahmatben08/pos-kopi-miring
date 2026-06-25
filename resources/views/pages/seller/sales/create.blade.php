<x-layout.seller title="Input Penjualan">
    <div class="max-w-3xl">
        <form action="{{ route('seller.sales.store') }}" method="POST" class="space-y-md">
            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Pilih Produk</h2>
                <div x-data="{ selected: null }" class="grid grid-cols-1 sm:grid-cols-2 gap-sm">
                    @forelse ($products as $product)
                        <label
                            class="p-4 rounded-lg border cursor-pointer transition-all"
                            :class="selected == {{ $product->id }} ? 'border-brand-accent bg-brand-accent/5 shadow-level-1' : 'border-outline-variant/30 hover:border-outline-variant'"
                        >
                            <input type="radio" name="product_id" value="{{ $product->id }}" class="sr-only" x-model="selected">
                            <p class="font-label-md text-label-md">{{ $product->name }}</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $product->origin ?? 'Indonesia' }}</p>
                            @if ($product->variants->isNotEmpty())
                                <p class="font-label-sm text-label-sm text-brand-accent mt-sm">Mulai Rp {{ number_format($product->variants->min('selling_price'), 0, ',', '.') }}</p>
                            @endif
                        </label>
                    @empty
                        <p class="col-span-full text-center font-body-sm text-body-sm text-on-surface-variant py-md">Tidak ada produk tersedia.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Detail Penjualan</h2>
                <div class="space-y-md">
                    <x-ui.select
                        name="variant_id"
                        label="Pilih Varian"
                        :options="$products->flatMap(fn($p) => $p->variants->map(fn($v) => ['value' => $v->id, 'label' => "{$p->name} - {$v->weight_grams}g (Stok: {$v->stock_quantity})", 'data-product' => $p->name])->toArray())"
                        placeholder="Pilih varian..."
                        required
                    />
                    <div class="grid grid-cols-2 gap-md">
                        <x-ui.input name="quantity" label="Kuantitas" type="number" placeholder="10" required />
                        <x-ui.input name="sale_date" label="Tanggal" type="date" :value="now()->toDateString()" required />
                    </div>
                    <x-ui.input name="notes" label="Catatan (opsional)" placeholder="Catatan penjualan..." />
                </div>
            </x-card>

            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Ringkasan</h2>
                <div class="space-y-sm">
                    <div class="flex justify-between py-2 border-b border-outline-variant/20">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Subtotal</span>
                        <span class="font-label-md text-label-md">-</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="font-label-md text-label-md text-primary">Total</span>
                        <span class="font-label-md text-label-md text-brand-accent">-</span>
                    </div>
                </div>
            </x-card>

            <div class="flex justify-end gap-sm">
                <x-ui.button variant="ghost" :tag="'a'" :href="route('seller.dashboard')">Batal</x-ui.button>
                <x-ui.button variant="primary" type="submit">
                    <x-icon name="save" class="text-[18px]" />
                    Simpan Penjualan
                </x-ui.button>
            </div>
        </form>
    </div>
</x-layout.seller>
