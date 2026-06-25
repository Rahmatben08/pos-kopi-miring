<x-layout.admin title="Produk">
    <div x-data="{ showModal: false }">
        <div class="flex items-center justify-between mb-lg">
            <div>
                <p class="font-body-md text-body-md text-on-surface-variant">Kelola produk kopi</p>
            </div>
            <div class="flex gap-sm">
                <x-ui.button variant="outline" @click="showModal = true">
                    <x-icon name="add" class="text-[18px]" />
                    Produk Cepat
                </x-ui.button>
                <x-ui.button :tag="'a'" :href="route('admin.products.create')" variant="primary">
                    <x-icon name="add" class="text-[18px]" />
                    Tambah Produk
                </x-ui.button>
            </div>
        </div>

        <form action="{{ route('admin.products.index') }}" method="GET" class="mb-md">
            <div class="flex flex-col sm:flex-row gap-sm">
                <div class="flex-1">
                    <x-ui.input name="search" placeholder="Cari produk..." :value="request('search')" />
                </div>
                <x-ui.select
                    name="category"
                    :options="[
                        '' => 'Semua Kategori',
                        'arabika' => 'Arabika',
                        'robusta' => 'Robusta',
                        'blend' => 'Blend',
                    ]"
                    :value="request('category')"
                />
                <x-ui.button variant="secondary">
                    <x-icon name="filter_list" class="text-[18px]" />
                    Filter
                </x-ui.button>
            </div>
        </form>

        <x-card padding="none">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low border-b border-outline-variant/30">
                    <tr>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Produk</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Kategori</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Varian</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Stok</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Status</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-sm">
                                    <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center overflow-hidden">
                                        @if ($product->primaryImage())
                                            <img src="{{ Storage::url($product->primaryImage()->path) }}" alt="" class="w-full h-full object-cover">
                                        @else
                                            <x-icon name="local_cafe" class="text-[20px] text-outline" />
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-label-md text-label-md">{{ $product->name }}</p>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $product->sku }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <x-ui.badge variant="primary" size="sm">{{ $product->category->value }}</x-ui.badge>
                            </td>
                            <td class="px-4 py-3 font-body-sm text-body-sm">{{ $product->variants->count() }} varian</td>
                            <td class="px-4 py-3 font-body-sm text-body-sm">{{ $product->variants->sum('stock_quantity') }}</td>
                            <td class="px-4 py-3">
                                <x-ui.badge :variant="$product->is_active ? 'success' : 'default'" size="sm">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</x-ui.badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-xs">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="p-2 rounded-lg hover:bg-surface-container-low text-on-surface-variant hover:text-primary">
                                        <x-icon name="edit" class="text-[18px]" />
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg hover:bg-error/10 text-on-surface-variant hover:text-error">
                                            <x-icon name="delete" class="text-[18px]" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                                Belum ada produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-card>

        <div class="mt-md">
            {{ $products->links() }}
        </div>

        <x-ui.modal :show="showModal" title="Tambah Produk Cepat" @close="showModal = false">
            <form action="{{ route('admin.products.quick-store') }}" method="POST" class="space-y-md">
                @csrf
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
                <div class="grid grid-cols-2 gap-sm">
                    <x-ui.input name="variants[0][weight_grams]" label="Berat (gram)" type="number" placeholder="250" />
                    <x-ui.input name="variants[0][stock_quantity]" label="Stok" type="number" placeholder="100" />
                </div>
                <div class="grid grid-cols-2 gap-sm">
                    <x-ui.input name="variants[0][hpp]" label="HPP" type="number" placeholder="50000" />
                    <x-ui.input name="variants[0][selling_price]" label="Harga Jual" type="number" placeholder="75000" />
                </div>
                <div class="flex justify-end gap-sm pt-sm">
                    <x-ui.button variant="ghost" @click="showModal = false" type="button">Batal</x-ui.button>
                    <x-ui.button variant="primary" type="submit">Simpan</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layout.admin>
