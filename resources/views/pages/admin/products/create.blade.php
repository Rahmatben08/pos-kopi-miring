<x-layout.admin title="Tambah Produk">
    <div class="max-w-3xl">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-lg">
            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Informasi Dasar</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <x-ui.input name="sku" label="SKU" placeholder="KOP-001" required />
                    <x-ui.input name="name" label="Nama Produk" placeholder="Kopi Arabika Gayo" required />
                    <x-ui.select
                        name="category"
                        label="Kategori"
                        :options="[
                            'arabika' => 'Arabika',
                            'robusta' => 'Robusta',
                            'blend' => 'Blend',
                        ]"
                        required
                    />
                    <x-ui.select
                        name="roast_level"
                        label="Roast Level"
                        :options="[
                            'light' => 'Light',
                            'medium' => 'Medium',
                            'medium_dark' => 'Medium Dark',
                            'dark' => 'Dark',
                        ]"
                    />
                    <x-ui.input name="origin" label="Asal" placeholder="Gayo, Aceh" />
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="is_active" value="1" checked class="rounded border-outline-variant text-brand-accent focus:ring-brand-accent">
                        <label for="is_active" class="font-label-sm text-label-sm text-on-surface-variant">Aktif</label>
                    </div>
                </div>
                <div class="mt-md">
                    <div class="flex flex-col gap-1">
                        <label class="font-label-sm text-label-sm text-on-surface-variant">Deskripsi</label>
                        <textarea
                            name="description"
                            rows="4"
                            class="w-full px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:border-brand-accent focus:ring-1 focus:ring-brand-accent/30 transition-colors"
                            placeholder="Deskripsi produk..."
                        ></textarea>
                    </div>
                </div>
            </x-card>

            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Varian Produk</h2>
                <div x-data="{ variants: [{ weight_grams: '', hpp: '', selling_price: '', stock_quantity: '' }] }" class="space-y-sm">
                    <template x-for="(variant, index) in variants" :key="index">
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-sm p-3 rounded-lg bg-surface-container-low">
                            <x-ui.input :name="'variants[' + index + '][weight_grams]'" placeholder="Berat (g)" type="number" x-model="variant.weight_grams" />
                            <x-ui.input :name="'variants[' + index + '][hpp]'" placeholder="HPP" type="number" x-model="variant.hpp" />
                            <x-ui.input :name="'variants[' + index + '][selling_price]'" placeholder="Harga Jual" type="number" x-model="variant.selling_price" />
                            <x-ui.input :name="'variants[' + index + '][stock_quantity]'" placeholder="Stok" type="number" x-model="variant.stock_quantity" />
                            <button
                                type="button"
                                x-show="variants.length > 1"
                                @click="variants.splice(index, 1)"
                                class="p-2 rounded-lg text-error hover:bg-error/10"
                            >
                                <x-icon name="delete" class="text-[20px]" />
                            </button>
                        </div>
                    </template>
                    <button
                        type="button"
                        @click="variants.push({ weight_grams: '', hpp: '', selling_price: '', stock_quantity: '' })"
                        class="font-label-sm text-label-sm text-brand-accent hover:underline"
                    >
                        <x-icon name="add" class="text-[16px] inline" />
                        Tambah Varian
                    </button>
                </div>
            </x-card>

            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Gambar Produk</h2>
                <div class="border-2 border-dashed border-outline-variant rounded-lg p-lg text-center">
                    <x-icon name="cloud_upload" class="text-[48px] text-outline mb-sm" />
                    <p class="font-body-sm text-body-sm text-on-surface-variant mb-sm">Drag & drop gambar atau klik untuk upload</p>
                    <input type="file" name="images[]" multiple accept="image/*" class="hidden" id="image-upload" />
                    <label for="image-upload" class="inline-block">
                        <x-ui.button variant="outline" type="button">
                            <x-icon name="upload" class="text-[18px]" />
                            Pilih File
                        </x-ui.button>
                    </label>
                </div>
            </x-card>

            <div class="flex justify-end gap-sm">
                <x-ui.button variant="ghost" :tag="'a'" :href="route('admin.products.index')">Batal</x-ui.button>
                <x-ui.button variant="primary" type="submit">Simpan Produk</x-ui.button>
            </div>
        </form>
    </div>
</x-layout.admin>
