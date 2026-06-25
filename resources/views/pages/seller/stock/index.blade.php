<x-layout.seller title="Stok Etalase">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-md">
        @forelse ($products as $product)
            @foreach ($product->variants as $variant)
                <x-card padding="md">
                    <div class="flex items-center gap-sm mb-sm">
                        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center">
                            @if ($product->primaryImage())
                                <img src="{{ Storage::url($product->primaryImage()->path) }}" alt="" class="w-full h-full object-cover rounded-lg">
                            @else
                                <x-icon name="local_cafe" class="text-[24px] text-outline" />
                            @endif
                        </div>
                        <div>
                            <p class="font-label-md text-label-md">{{ $product->name }}</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $variant->weight_grams }}g</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Stok</span>
                        <span class="font-label-md text-label-md {{ $variant->stock_quantity < 50 ? 'text-error' : 'text-success' }}">{{ $variant->stock_quantity }}</span>
                    </div>
                    <div class="mt-sm">
                        <div class="h-2 bg-surface-container rounded-full overflow-hidden">
                            <div
                                class="h-full bg-brand-accent rounded-full transition-all"
                                style="width: {{ min(100, ($variant->stock_quantity / 200) * 100) }}%"
                            ></div>
                        </div>
                    </div>
                </x-card>
            @endforeach
        @empty
            <div class="col-span-full text-center py-xl">
                <p class="font-body-md text-body-md text-on-surface-variant">Tidak ada stok produk.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-md">
        {{ $products->links() }}
    </div>
</x-layout.seller>
