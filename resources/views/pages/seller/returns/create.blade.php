<x-layout.seller title="Input Retur">
    <div class="max-w-2xl">
        <form action="{{ route('seller.returns.store') }}" method="POST" class="space-y-md">
            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Pilih Produk</h2>
                <x-ui.select
                    name="variant_id"
                    label="Produk"
                    :options="$sales->map(fn($s) => ['value' => $s->variant_id, 'label' => ($s->variant->product->name ?? '-') . ' - ' . $s->variant->weight_grams . 'g'])->toArray()"
                    placeholder="Pilih produk dari pembelian sebelumnya..."
                    required
                />
            </x-card>

            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Detail Retur</h2>
                <div class="space-y-md">
                    <x-ui.input name="quantity" label="Jumlah Retur" type="number" placeholder="10" required />
                    <div class="flex flex-col gap-1">
                        <label class="font-label-sm text-label-sm text-on-surface-variant">Alasan Retur</label>
                        <textarea
                            name="reason"
                            rows="4"
                            class="w-full px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:border-brand-accent focus:ring-1 focus:ring-brand-accent/30 transition-colors"
                            placeholder="Jelaskan alasan retur..."
                            required
                        ></textarea>
                    </div>
                </div>
            </x-card>

            <div class="flex justify-end gap-sm">
                <x-ui.button variant="ghost" :tag="'a'" :href="route('seller.dashboard')">Batal</x-ui.button>
                <x-ui.button variant="primary" type="submit">
                    <x-icon name="send" class="text-[18px]" />
                    Ajukan Retur
                </x-ui.button>
            </div>
        </form>
    </div>
</x-layout.seller>
