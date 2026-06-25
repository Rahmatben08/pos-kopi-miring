<x-layout.admin title="Stok Gudang">
    <form action="{{ route('admin.stock.index') }}" method="GET" class="mb-md">
        <div class="flex flex-col sm:flex-row gap-sm">
            <div class="flex-1">
                <x-ui.input name="search" placeholder="Cari produk..." :value="request('search')" />
            </div>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="low_stock" value="1" @checked(request('low_stock')) class="rounded border-outline-variant text-brand-accent focus:ring-brand-accent">
                <span class="font-label-sm text-label-sm text-on-surface-variant">Stok Menipis (&lt;50)</span>
            </label>
        </div>
    </form>

    <x-card padding="none">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant/30">
                <tr>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Produk</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Varian</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Stok</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($products as $product)
                    @foreach ($product->variants as $variant)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-label-md text-label-md">{{ $product->name }}</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $product->sku }}</p>
                            </td>
                            <td class="px-4 py-3 font-body-sm text-body-sm">{{ $variant->weight_grams }}g</td>
                            <td class="px-4 py-3 font-label-md text-label-md {{ $variant->stock_quantity < 50 ? 'text-error' : '' }}">{{ $variant->stock_quantity }}</td>
                            <td class="px-4 py-3">
                                <x-ui.badge :variant="$variant->stock_quantity < 50 ? 'error' : 'success'" size="sm">
                                    {{ $variant->stock_quantity < 50 ? 'Menipis' : 'Aman' }}
                                </x-ui.badge>
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                            Tidak ada data stok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div class="mt-md">
        {{ $products->links() }}
    </div>
</x-layout.admin>
