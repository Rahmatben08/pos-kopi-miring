<x-layout.public title="Katalog Produk">
    <div class="max-w-container-max mx-auto px-md py-lg">
        <div class="mb-lg">
            <h1 class="font-headline-md text-headline-md text-primary mb-sm">Katalog Produk</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">Temukan kopi terbaik dari seluruh nusantara</p>
        </div>

        <div class="flex flex-col md:flex-row gap-md mb-lg">
            <form action="{{ route('catalog') }}" method="GET" class="flex flex-col sm:flex-row gap-sm flex-1">
                <div class="flex-1">
                    <x-ui.input name="search" placeholder="Cari kopi..." :value="request('search')" />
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
                <x-ui.button variant="primary" size="md">
                    <x-icon name="search" class="text-[18px]" />
                    Cari
                </x-ui.button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-md">
            @forelse ($products as $product)
                <x-card hover>
                    <a href="{{ route('catalog.product', $product) }}" class="block">
                        <div class="aspect-square bg-surface-container rounded-lg mb-sm flex items-center justify-center overflow-hidden">
                            @if ($product->primaryImage)
                                <img src="{{ Storage::url($product->primaryImage->path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="material-symbols-outlined text-[64px] text-outline" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 mb-xs">
                            <x-ui.badge variant="primary" size="sm">{{ $product->category->value }}</x-ui.badge>
                            @if ($product->roast_level)
                                <x-ui.badge size="sm">{{ $product->roast_level->value }}</x-ui.badge>
                            @endif
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-xs">{{ $product->name }}</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mb-sm line-clamp-2">{{ Str::limit($product->description, 80) }}</p>
                        @if ($product->variants->isNotEmpty())
                            <p class="font-label-md text-label-md text-brand-accent">
                                Mulai dari Rp {{ number_format($product->variants->min('selling_price'), 0, ',', '.') }}
                            </p>
                        @endif
                    </a>
                </x-card>
            @empty
                <div class="col-span-full text-center py-xl">
                    <span class="material-symbols-outlined text-[64px] text-outline mb-md" style="font-variation-settings: 'FILL' 0;">search_off</span>
                    <p class="font-body-md text-body-md text-on-surface-variant">Tidak ada produk ditemukan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-lg">
            {{ $products->links() }}
        </div>
    </div>
</x-layout.public>
