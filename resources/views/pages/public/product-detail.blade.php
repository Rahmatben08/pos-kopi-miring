<x-layout.public title="{{ $product->name }}">
    <main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex text-[12px] font-label-sm text-outline mb-8">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="hover:text-primary-container transition-colors">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-[16px] mx-1">chevron_right</span>
                        <a href="{{ route('catalog') }}" class="hover:text-primary-container transition-colors">Produk</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-[16px] mx-1">chevron_right</span>
                        <span class="text-primary-container font-semibold">{{ $product->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        {{-- Product Hero Section --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-lg md:gap-gutter lg:gap-lg mb-xl">
            {{-- Left Column: Imagery (45%) --}}
            <div class="md:col-span-5 flex flex-col gap-4">
                <div class="bg-[#F0E8DA] rounded-2xl aspect-square flex items-center justify-center p-8 shadow-level-1 overflow-hidden relative">
                    @if ($product->primaryImage)
                        <img src="{{ str_starts_with($product->primaryImage->path, 'http') ? $product->primaryImage->path : Storage::url($product->primaryImage->path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain mix-blend-multiply">
                    @else
                        <span class="material-symbols-outlined text-[120px] text-outline" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                    @endif
                </div>
                {{-- Thumbnails --}}
                <div class="flex gap-4 justify-center md:justify-start">
                    <button class="w-[60px] h-[60px] rounded-full bg-[#F0E8DA] border-2 border-brand-gold overflow-hidden focus:outline-none flex-shrink-0">
                        @if ($product->primaryImage)
                            <img src="{{ str_starts_with($product->primaryImage->path, 'http') ? $product->primaryImage->path : Storage::url($product->primaryImage->path) }}" alt="Thumbnail 1" class="w-full h-full object-cover mix-blend-multiply opacity-80">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-surface-tint">
                                <span class="material-symbols-outlined">image</span>
                            </div>
                        @endif
                    </button>
                    <button class="w-[60px] h-[60px] rounded-full bg-[#F0E8DA] border-2 border-transparent hover:border-brand-gold/50 overflow-hidden focus:outline-none flex-shrink-0 transition-colors">
                        <div class="w-full h-full flex items-center justify-center text-surface-tint">
                            <span class="material-symbols-outlined">image</span>
                        </div>
                    </button>
                    <button class="w-[60px] h-[60px] rounded-full bg-[#F0E8DA] border-2 border-transparent hover:border-brand-gold/50 overflow-hidden focus:outline-none flex-shrink-0 transition-colors">
                        <div class="w-full h-full flex items-center justify-center text-surface-tint">
                            <span class="material-symbols-outlined">image</span>
                        </div>
                    </button>
                </div>
            </div>

            {{-- Right Column: Details (55%) --}}
            <div class="md:col-span-7 flex flex-col">
                {{-- Meta Tags --}}
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-3 py-1 rounded-full border border-primary-container text-primary-container text-label-sm font-label-sm bg-transparent">{{ $product->category->value }}</span>
                    @if ($product->roast_level)
                        <span class="px-3 py-1 rounded-full border border-primary-container text-primary-container text-label-sm font-label-sm bg-transparent">{{ $product->roast_level->value }}</span>
                    @endif
                    <span class="px-3 py-1 rounded-full bg-brand-gold text-white text-label-sm font-label-sm font-bold tracking-wider">BEST SELLER</span>
                </div>

                {{-- Title & Subtitle --}}
                <h1 class="text-headline-md font-headline-md text-primary-container mb-2">{{ $product->name }}</h1>
                <p class="text-body-sm font-body-sm text-outline mb-4">Single Origin · {{ $product->roast_level?->value ?? 'Medium Roast' }} · {{ $product->origin ?? 'Indonesia' }}</p>

                {{-- Rating --}}
                <div class="flex items-center gap-2 mb-8">
                    <div class="flex text-brand-gold">
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    <span class="text-body-sm font-body-sm font-bold text-primary-container">4.9</span>
                    <span class="text-body-sm font-body-sm text-outline">(127 ulasan)</span>
                </div>

                {{-- Price Card --}}
                <div class="bg-surface rounded-[12px] p-4 md:p-6 mb-8 shadow-level-1 border border-outline-variant/30">
                    <div class="uppercase text-label-sm font-label-sm text-surface-tint tracking-widest mb-1">Harga Jual</div>
                    <div class="flex items-baseline gap-2 mb-4">
                        @php $firstVariant = $product->variants->first(); @endphp
                        <span class="text-[32px] font-bold text-brand-gold leading-none">Rp {{ $firstVariant ? number_format($firstVariant->selling_price, 0, ',', '.') : '0' }}</span>
                        <span class="text-body-sm font-body-sm text-on-surface-variant">per kemasan {{ $firstVariant ? $firstVariant->weight_grams : '250' }}g</span>
                    </div>
                    <hr class="border-t border-[#E5DCC5] mb-4" />
                    <div class="text-label-sm font-label-sm text-primary-container mb-3">Pilih Ukuran</div>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($product->variants as $index => $variant)
                            <button class="px-4 py-2 rounded-full {{ $index === 0 ? 'bg-primary-container text-white' : 'bg-transparent text-primary-container border border-primary-container hover:bg-surface-container-low' }} text-label-sm font-label-sm transition-colors">
                                {{ $variant->weight_grams }}g - Rp {{ number_format($variant->selling_price, 0, ',', '.') }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Description --}}
                <div class="prose prose-sm mb-lg">
                    <p class="font-body-md text-body-md text-on-surface">{{ $product->description }}</p>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row gap-4 mb-xl">
                    <button class="flex-1 h-[50px] bg-primary-container text-white rounded flex items-center justify-center gap-2 hover:bg-primary transition-colors font-label-md shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">chat</span>
                        Pesan via WhatsApp
                    </button>
                    <button class="h-[50px] px-6 bg-transparent text-primary-container border border-primary-container rounded flex items-center justify-center gap-2 hover:bg-surface-container-low transition-colors font-label-md">
                        <span class="material-symbols-outlined text-[20px]">share</span>
                        Bagikan Produk
                    </button>
                </div>
            </div>
        </div>
    </main>
</x-layout.public>
