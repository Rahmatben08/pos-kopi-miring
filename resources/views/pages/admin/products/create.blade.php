<x-layout.admin title="Tambah Produk">
    <style>
        .ambient-shadow {
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
        .form-section {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
    </style>

    <div class="max-w-4xl">
        {{-- Page Header --}}
        <div class="mb-lg">
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2">Inventory Management</p>
            <h2 class="font-headline-md text-headline-md text-primary-container">Tambah Produk Baru</h2>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-lg">
            @csrf

            {{-- Informasi Dasar --}}
            <div class="form-section">
                <div class="flex items-center gap-3 mb-md">
                    <span class="material-symbols-outlined text-primary-container">info</span>
                    <h3 class="font-headline-sm text-headline-sm text-primary-container">Informasi Dasar</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div>
                        <label class="font-label-sm text-label-sm text-on-surface-variant mb-2 block">SKU <span class="text-error">*</span></label>
                        <input type="text" name="sku" value="{{ old('sku') }}" required class="w-full px-4 py-2.5 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all" placeholder="KOP-001" />
                        @error('sku') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="font-label-sm text-label-sm text-on-surface-variant mb-2 block">Nama Produk <span class="text-error">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2.5 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all" placeholder="Kopi Arabika Gayo" />
                        @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="font-label-sm text-label-sm text-on-surface-variant mb-2 block">Kategori <span class="text-error">*</span></label>
                        <select name="category" required class="w-full px-4 py-2.5 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all">
                            <option value="">Pilih Kategori</option>
                            <option value="arabika" {{ old('category') === 'arabika' ? 'selected' : '' }}>Arabika</option>
                            <option value="robusta" {{ old('category') === 'robusta' ? 'selected' : '' }}>Robusta</option>
                            <option value="blend" {{ old('category') === 'blend' ? 'selected' : '' }}>Blend</option>
                        </select>
                        @error('category') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="font-label-sm text-label-sm text-on-surface-variant mb-2 block">Roast Level</label>
                        <select name="roast_level" class="w-full px-4 py-2.5 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all">
                            <option value="">Pilih Roast Level</option>
                            <option value="light" {{ old('roast_level') === 'light' ? 'selected' : '' }}>Light</option>
                            <option value="medium" {{ old('roast_level') === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="medium_dark" {{ old('roast_level') === 'medium_dark' ? 'selected' : '' }}>Medium Dark</option>
                            <option value="dark" {{ old('roast_level') === 'dark' ? 'selected' : '' }}>Dark</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-label-sm text-label-sm text-on-surface-variant mb-2 block">Asal</label>
                        <input type="text" name="origin" value="{{ old('origin') }}" class="w-full px-4 py-2.5 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all" placeholder="Gayo, Aceh" />
                    </div>
                    <div class="flex items-center gap-2 pt-6">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 rounded border-outline-variant text-primary-container focus:ring-primary-container">
                        <label for="is_active" class="font-label-sm text-label-sm text-on-surface-variant">Aktif</label>
                    </div>
                </div>
                <div class="mt-md">
                    <label class="font-label-sm text-label-sm text-on-surface-variant mb-2 block">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2.5 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all resize-none" placeholder="Deskripsi produk...">{{ old('description') }}</textarea>
                </div>
            </div>

            {{-- Varian Produk --}}
            <div class="form-section">
                <div class="flex items-center gap-3 mb-md">
                    <span class="material-symbols-outlined text-primary-container">inventory_2</span>
                    <h3 class="font-headline-sm text-headline-sm text-primary-container">Varian Produk</h3>
                </div>
                <div x-data="{ variants: [{ weight_grams: '', hpp: '', selling_price: '', stock_quantity: '' }] }" class="space-y-sm">
                    <template x-for="(variant, index) in variants" :key="index">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-sm p-4 rounded-lg bg-surface-container-low border border-outline-variant/30">
                            <div>
                                <label class="font-label-sm text-label-sm text-on-surface-variant mb-1 block text-xs">Berat (g)</label>
                                <input type="number" :name="'variants[' + index + '][weight_grams]'" x-model="variant.weight_grams" class="w-full px-3 py-2 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all" placeholder="250" />
                            </div>
                            <div>
                                <label class="font-label-sm text-label-sm text-on-surface-variant mb-1 block text-xs">HPP</label>
                                <input type="number" :name="'variants[' + index + '][hpp]'" x-model="variant.hpp" class="w-full px-3 py-2 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all" placeholder="50000" />
                            </div>
                            <div>
                                <label class="font-label-sm text-label-sm text-on-surface-variant mb-1 block text-xs">Harga Jual</label>
                                <input type="number" :name="'variants[' + index + '][selling_price]'" x-model="variant.selling_price" class="w-full px-3 py-2 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all" placeholder="75000" />
                            </div>
                            <div>
                                <label class="font-label-sm text-label-sm text-on-surface-variant mb-1 block text-xs">Stok</label>
                                <input type="number" :name="'variants[' + index + '][stock_quantity]'" x-model="variant.stock_quantity" class="w-full px-3 py-2 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm transition-all" placeholder="100" />
                            </div>
                            <div class="flex items-end">
                                <button
                                    type="button"
                                    x-show="variants.length > 1"
                                    @click="variants.splice(index, 1)"
                                    class="p-2 rounded-lg text-error hover:bg-error/10 transition-colors"
                                    title="Hapus varian"
                                >
                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                </button>
                            </div>
                        </div>
                    </template>
                    <button
                        type="button"
                        @click="variants.push({ weight_grams: '', hpp: '', selling_price: '', stock_quantity: '' })"
                        class="flex items-center gap-2 font-label-sm text-label-sm text-primary-container hover:bg-primary-container/5 px-4 py-2 rounded-lg transition-colors"
                    >
                        <span class="material-symbols-outlined text-[18px]">add_circle</span>
                        Tambah Varian
                    </button>
                </div>
            </div>

            {{-- Gambar Produk --}}
            <div class="form-section">
                <div class="flex items-center gap-3 mb-md">
                    <span class="material-symbols-outlined text-primary-container">image</span>
                    <h3 class="font-headline-sm text-headline-sm text-primary-container">Gambar Produk</h3>
                </div>
                <div class="border-2 border-dashed border-outline-variant rounded-xl p-lg text-center hover:border-primary-container transition-colors">
                    <span class="material-symbols-outlined text-[48px] text-outline mb-sm block">cloud_upload</span>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mb-sm">Drag & drop gambar atau klik untuk upload</p>
                    <p class="text-xs text-outline mb-md">Format: JPG, PNG, WEBP. Maksimal 2MB per file.</p>
                    <input type="file" name="images[]" multiple accept="image/*" class="hidden" id="image-upload" />
                    <label for="image-upload" class="inline-block cursor-pointer">
                        <span class="inline-flex items-center gap-2 px-6 py-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg hover:bg-surface-container-low transition-colors font-label-sm text-label-sm text-on-surface">
                            <span class="material-symbols-outlined text-[18px]">upload</span>
                            Pilih File
                        </span>
                    </label>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex justify-end gap-sm pt-md">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 rounded-lg font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-low transition-colors">Batal</a>
                <button type="submit" class="bg-primary-container hover:bg-primary-container/90 text-white px-6 py-2.5 rounded-lg font-label-sm transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</x-layout.admin>
