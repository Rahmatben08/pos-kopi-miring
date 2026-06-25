<x-layout.public title="{{ $product->name }}">
    <div class="max-w-container-max mx-auto px-md py-lg">
        <nav class="flex items-center gap-2 mb-lg text-sm">
            <a href="{{ route('home') }}" class="text-on-surface-variant hover:text-primary">Beranda</a>
            <x-icon name="chevron_right" class="text-[16px] text-outline" />
            <a href="{{ route('catalog') }}" class="text-on-surface-variant hover:text-primary">Katalog</a>
            <x-icon name="chevron_right" class="text-[16px] text-outline" />
            <span class="text-primary">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-lg">
            <div class="aspect-square bg-surface-container rounded-xl flex items-center justify-center overflow-hidden">
                @if ($product->primaryImage)
                    <img src="{{ Storage::url($product->primaryImage->path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <span class="material-symbols-outlined text-[120px] text-outline" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                @endif
            </div>

            <div>
                <div class="flex items-center gap-2 mb-sm">
                    <x-ui.badge variant="primary">{{ $product->category->value }}</x-ui.badge>
                    @if ($product->roast_level)
                        <x-ui.badge>{{ $product->roast_level->value }}</x-ui.badge>
                    @endif
                </div>

                <h1 class="font-headline-md text-headline-md text-primary mb-sm">{{ $product->name }}</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-md">{{ $product->origin ?? 'Indonesia' }}</p>

                <div class="prose prose-sm mb-lg">
                    <p class="font-body-md text-body-md text-on-surface">{{ $product->description }}</p>
                </div>

                <h3 class="font-label-md text-label-md text-primary mb-sm">Pilih Varian</h3>
                <div class="space-y-sm mb-lg">
                    @foreach ($product->variants as $variant)
                        <div class="flex items-center justify-between p-3 rounded-lg border border-outline-variant/30 hover:border-brand-accent cursor-pointer transition-colors">
                            <div>
                                <p class="font-label-md text-label-md">{{ $variant->weight_grams }}g</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Stok: {{ $variant->stock_quantity }}</p>
                            </div>
                            <p class="font-label-md text-label-md text-brand-accent">Rp {{ number_format($variant->selling_price, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="flex gap-sm">
                    <x-ui.button variant="primary" size="lg" class="flex-1">
                        <x-icon name="shopping_cart" class="text-[20px]" :filled="true" />
                        Beli Sekarang
                    </x-ui.button>
                    <x-ui.button variant="outline" size="lg">
                        <x-icon name="share" class="text-[20px]" />
                    </x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layout.public>
