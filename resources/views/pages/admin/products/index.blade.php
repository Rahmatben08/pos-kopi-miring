<x-layout.admin title="Produk">
    <style>
        .ambient-shadow {
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
        .ambient-shadow-hover:hover {
            box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12);
        }
    </style>

    <div x-data="{ showModal: false }">
        {{-- Page Header --}}
        <div class="flex justify-between items-end mb-lg">
            <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2">Inventory Management</p>
                <h2 class="font-headline-md text-headline-md text-primary-container">Master Data Produk</h2>
            </div>
            <button class="bg-accent hover:bg-accent/90 text-white px-6 py-3 rounded flex items-center gap-2 font-label-md transition-colors" @click="showModal = true">
                <span class="material-symbols-outlined text-[20px]">add</span>
                Tambah Produk
            </button>
        </div>

        {{-- Filter & Search Section --}}
        <form action="{{ route('admin.products.index') }}" method="GET" class="bg-surface-container-lowest rounded-xl p-md ambient-shadow mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
            {{-- Pills --}}
            <div class="flex gap-2 overflow-x-auto w-full md:w-auto pb-2 md:pb-0">
                <button type="submit" name="category" value="" class="px-4 py-2 rounded-full {{ !request('category') ? 'bg-primary-container text-white' : 'bg-surface-variant text-on-surface hover:bg-outline-variant' }} transition-colors font-label-sm whitespace-nowrap">Semua</button>
                <button type="submit" name="category" value="arabika" class="px-4 py-2 rounded-full {{ request('category') === 'arabika' ? 'bg-primary-container text-white' : 'bg-surface-variant text-on-surface hover:bg-outline-variant' }} transition-colors font-label-sm whitespace-nowrap">Arabika</button>
                <button type="submit" name="category" value="robusta" class="px-4 py-2 rounded-full {{ request('category') === 'robusta' ? 'bg-primary-container text-white' : 'bg-surface-variant text-on-surface hover:bg-outline-variant' }} transition-colors font-label-sm whitespace-nowrap">Robusta</button>
                <button type="submit" name="category" value="blend" class="px-4 py-2 rounded-full {{ request('category') === 'blend' ? 'bg-primary-container text-white' : 'bg-surface-variant text-on-surface hover:bg-outline-variant' }} transition-colors font-label-sm whitespace-nowrap">Blend</button>
            </div>
            {{-- Search --}}
            <div class="relative w-full md:w-80">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input name="search" value="{{ request('search') }}" class="w-full pl-10 pr-4 py-2 bg-surface-bright border border-outline-variant rounded-lg focus:border-primary-container focus:ring-1 focus:ring-primary-container outline-none text-body-sm font-body-sm placeholder:text-outline transition-all" placeholder="Cari nama produk, SKU..." type="text"/>
            </div>
        </form>

        {{-- Data Table --}}
        <div class="bg-surface-container-lowest rounded-xl ambient-shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-surface-variant">
                            <th class="p-4 font-label-sm text-on-surface-variant w-16">Foto</th>
                            <th class="p-4 font-label-sm text-on-surface-variant">Nama Produk</th>
                            <th class="p-4 font-label-sm text-on-surface-variant">Kategori</th>
                            <th class="p-4 font-label-sm text-on-surface-variant">Varian</th>
                            <th class="p-4 font-label-sm text-on-surface-variant text-right">Harga Jual</th>
                            <th class="p-4 font-label-sm text-on-surface-variant text-right">HPP</th>
                            <th class="p-4 font-label-sm text-on-surface-variant text-center">Margin %</th>
                            <th class="p-4 font-label-sm text-on-surface-variant text-center">Status</th>
                            <th class="p-4 font-label-sm text-on-surface-variant text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="font-body-sm text-on-surface divide-y divide-surface-variant">
                        @forelse ($products as $product)
                            <tr class="hover:bg-surface-bright/50 transition-colors group">
                                {{-- Foto --}}
                                <td class="p-4">
                                    <div class="w-12 h-12 rounded bg-surface-container overflow-hidden border border-outline-variant flex items-center justify-center">
                                        @php $primaryImg = $product->primaryImage; @endphp
                                        @if ($primaryImg)
                                            @php
                                                $imgPath = $primaryImg->path;
                                                $imgUrl = str_starts_with($imgPath, 'http') ? $imgPath : Storage::url($imgPath);
                                            @endphp
                                            <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="material-symbols-outlined text-outline">image</span>
                                        @endif
                                    </div>
                                </td>
                                {{-- Nama Produk --}}
                                <td class="p-4">
                                    <p class="font-label-md text-primary-container mb-0.5">{{ $product->name }}</p>
                                    <p class="text-[12px] text-outline">SKU: {{ $product->sku }}</p>
                                </td>
                                {{-- Kategori --}}
                                <td class="p-4">{{ ucfirst($product->category->value) }}</td>
                                {{-- Varian --}}
                                <td class="p-4">
                                    <div class="flex flex-col gap-1">
                                        @foreach($product->variants->take(2) as $variant)
                                            <span class="bg-surface-container px-2 py-0.5 rounded text-[11px] text-on-surface-variant inline-block w-fit">{{ $variant->weight_grams }}g</span>
                                        @endforeach
                                        @if($product->variants->count() > 2)
                                            <span class="text-[11px] text-outline">+{{ $product->variants->count() - 2 }} lainnya</span>
                                        @endif
                                    </div>
                                </td>
                                {{-- Harga Jual --}}
                                <td class="p-4 text-right">
                                    <div class="flex flex-col gap-1">
                                        @foreach($product->variants->take(2) as $variant)
                                            <span>Rp {{ number_format($variant->selling_price, 0, ',', '.') }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                {{-- HPP --}}
                                <td class="p-4 text-right">
                                    <div class="flex flex-col gap-1">
                                        @foreach($product->variants->take(2) as $variant)
                                            <span class="text-outline-variant">Rp {{ number_format($variant->hpp, 0, ',', '.') }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                {{-- Margin % --}}
                                <td class="p-4 text-center">
                                    <div class="flex flex-col gap-1 items-center">
                                        @foreach($product->variants->take(2) as $variant)
                                            @php
                                                $margin = $variant->hpp > 0 ? round((($variant->selling_price - $variant->hpp) / $variant->hpp) * 100, 1) : 0;
                                                $marginClass = $margin >= 25 ? 'text-emerald-600 bg-emerald-50' : ($margin >= 15 ? 'text-amber-600 bg-amber-50' : 'text-error bg-error-container/50');
                                            @endphp
                                            <span class="{{ $marginClass }} font-label-sm px-2 py-0.5 rounded">{{ $margin }}%</span>
                                        @endforeach
                                    </div>
                                </td>
                                {{-- Status --}}
                                <td class="p-4 text-center">
                                    <span class="inline-flex items-center gap-1.5 {{ $product->is_active ? 'bg-[#e6f4ea] text-[#137333] border-[#ceead6]' : 'bg-surface-variant text-on-surface-variant border-outline-variant' }} px-2.5 py-1 rounded-full text-[12px] font-medium border">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $product->is_active ? 'bg-[#137333]' : 'bg-outline' }}"></span>
                                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                {{-- Actions --}}
                                <td class="p-4 text-right">
                                    <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('admin.products.show', $product) }}" class="p-1.5 text-on-surface-variant hover:text-primary-container hover:bg-surface-container rounded transition-colors" title="View">
                                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                                        </a>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="p-1.5 text-on-surface-variant hover:text-accent hover:bg-surface-container rounded transition-colors" title="Edit">
                                            <span class="material-symbols-outlined text-[20px]">edit</span>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error/10 rounded transition-colors" title="Delete">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                                    Belum ada produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-md">
            {{ $products->links() }}
        </div>

        {{-- Quick Add Modal --}}
        <x-ui.modal x-show="showModal" title="Tambah Produk Cepat" @close="showModal = false">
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
