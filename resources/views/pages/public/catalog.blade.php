<x-layout.public title="Katalog Produk">
    <!-- Header Section -->
    <header class="py-xl px-margin-mobile md:px-margin-desktop text-center max-w-container-max mx-auto">
        <span class="text-[#C8892A] font-label-md text-label-md uppercase tracking-widest block mb-sm">KOLEKSI KAMI</span>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-md">Produk Kopi Miring</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
            Jelajahi pilihan biji kopi artisan dan racikan sachet premium kami. Dipanen dengan teliti oleh petani lokal, dipanggang dengan penuh dedikasi untuk menghadirkan cerita Nusantara di setiap cangkir Anda.
        </p>
    </header>

    <!-- Filter Bar -->
    <section class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto mb-xl">
        <form action="{{ route('catalog') }}" method="GET" id="catalogForm">
            <div class="bg-surface-container-lowest rounded-3xl shadow-[0px_4px_20px_rgba(61,28,2,0.06)] p-md flex flex-col gap-md">
                <!-- Search & Sort Row -->
                <div class="flex flex-col md:flex-row justify-between items-center gap-md w-full border-b border-surface-variant pb-md">
                    <div class="relative w-full md:w-1/2 lg:w-1/3">
                        <span class="material-symbols-outlined absolute left-sm top-1/2 transform -translate-y-1/2 text-outline">search</span>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari produk..."
                            class="w-full pl-xl pr-sm py-sm rounded-full border border-outline-variant bg-surface-bright focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-body-md font-body-md transition-colors"
                        />
                    </div>
                    <div class="flex items-center gap-sm w-full md:w-auto justify-end">
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Urutkan:</span>
                        <select name="sort" class="rounded-full border border-outline-variant bg-surface-bright py-xs pl-sm pr-xl text-body-sm font-body-sm focus:outline-none focus:border-primary">
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Terpopuler</option>
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                        </select>
                        <!-- View Toggle (hidden on mobile) -->
                        <div class="flex items-center bg-surface-variant rounded-full p-xs gap-xs ml-sm hidden md:flex">
                            <button type="button" id="gridViewBtn" onclick="setView('grid')" class="w-8 h-8 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined">grid_view</span>
                            </button>
                            <button type="button" id="listViewBtn" onclick="setView('list')" class="w-8 h-8 rounded-full flex items-center justify-center text-outline hover:text-primary transition-colors">
                                <span class="material-symbols-outlined">view_list</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Pill Filters -->
                <div class="flex flex-wrap gap-sm" id="pillFilters">
                    <button type="button" onclick="selectPill(this, '')" class="pill {{ !request('category') ? 'bg-primary-container text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant' }} px-md py-xs rounded-full font-label-md text-label-md transition-colors">
                        Semua Produk
                    </button>
                    <button type="button" onclick="selectPill(this, 'arabika')" class="pill {{ request('category') == 'arabika' ? 'bg-primary-container text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant' }} px-md py-xs rounded-full font-label-md text-label-md hover:bg-surface-variant hover:text-primary transition-colors">
                        Arabika
                    </button>
                    <button type="button" onclick="selectPill(this, 'robusta')" class="pill {{ request('category') == 'robusta' ? 'bg-primary-container text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant' }} px-md py-xs rounded-full font-label-md text-label-md hover:bg-surface-variant hover:text-primary transition-colors">
                        Robusta
                    </button>
                    <button type="button" onclick="selectPill(this, 'blend')" class="pill {{ request('category') == 'blend' ? 'bg-primary-container text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant' }} px-md py-xs rounded-full font-label-md text-label-md hover:bg-surface-variant hover:text-primary transition-colors">
                        Kopi Blend
                    </button>
                    <button type="button" onclick="selectPill(this, 'sachet')" class="pill {{ request('category') == 'sachet' ? 'bg-primary-container text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant' }} px-md py-xs rounded-full font-label-md text-label-md hover:bg-surface-variant hover:text-primary transition-colors">
                        Sachet Praktis
                    </button>
                    <button type="button" onclick="selectPill(this, '250g')" class="pill {{ request('weight') == '250g' ? 'bg-primary-container text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant' }} px-md py-xs rounded-full font-label-md text-label-md hover:bg-surface-variant hover:text-primary transition-colors">
                        Kemasan 250g
                    </button>
                    <button type="button" onclick="selectPill(this, '500g')" class="pill {{ request('weight') == '500g' ? 'bg-primary-container text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant' }} px-md py-xs rounded-full font-label-md text-label-md hover:bg-surface-variant hover:text-primary transition-colors">
                        Kemasan 500g
                    </button>
                    <button type="button" onclick="selectPill(this, '1kg')" class="pill {{ request('weight') == '1kg' ? 'bg-primary-container text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant' }} px-md py-xs rounded-full font-label-md text-label-md hover:bg-surface-variant hover:text-primary transition-colors">
                        Kemasan 1kg
                    </button>

                    <!-- Hidden inputs for form submission -->
                    <input type="hidden" name="category" id="categoryInput" value="{{ request('category') }}">
                    <input type="hidden" name="weight" id="weightInput" value="{{ request('weight') }}">
                </div>
            </div>
        </form>
    </section>

    <!-- Product Grid -->
    <main class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto mb-xl">
        <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter">
            @forelse ($products as $product)
                <article class="bg-surface-container-lowest rounded-2xl shadow-[0px_4px_20px_rgba(61,28,2,0.06)] hover:shadow-[0px_8px_30px_rgba(61,28,2,0.12)] transition-shadow duration-300 overflow-hidden flex flex-col group">
                    <!-- Product Image -->
                    <a href="{{ route('product.detail', $product) }}" class="relative h-64 bg-surface-container w-full overflow-hidden block">
                        @if ($product->primaryImage)
                            <img src="{{ str_starts_with($product->primaryImage->path, 'http') ? $product->primaryImage->path : Storage::url($product->primaryImage->path) }}" alt="{{ $product->name }}" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-surface-container">
                                <span class="material-symbols-outlined text-[64px] text-outline" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                            </div>
                        @endif

                        <!-- Badges -->
                        <div class="absolute top-sm left-sm flex gap-xs">
                            @if ($product->is_featured ?? false)
                                <span class="bg-[#C8892A] text-white px-sm py-1 rounded-full font-label-sm text-[10px] tracking-wider uppercase">Best Seller</span>
                            @endif
                            @if ($product->created_at->diffInDays(now()) <= 7)
                                <span class="bg-primary-container text-on-primary px-sm py-1 rounded-full font-label-sm text-[10px] tracking-wider uppercase">Baru</span>
                            @endif
                        </div>
                    </a>

                    <!-- Product Info -->
                    <div class="p-md flex flex-col flex-grow">
                        <!-- Category & Weight Badges -->
                        <div class="flex items-center gap-xs mb-sm">
                            @if ($product->category)
                                <span class="bg-[#F5ECD7] text-primary px-sm py-1 rounded-full font-label-sm text-label-sm">{{ $product->category->value ?? ucfirst($product->category) }}</span>
                            @endif
                            @if ($product->variants->isNotEmpty())
                                <span class="text-on-surface-variant font-body-sm text-body-sm">{{ $product->variants->first()->weight_label ?? '250g' }}</span>
                            @endif
                        </div>

                        <!-- Product Name -->
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-xs">
                            <a href="{{ route('product.detail', $product) }}" class="hover:opacity-80 transition-opacity">{{ $product->name }}</a>
                        </h3>

                        <!-- Origin Location -->
                        @if ($product->origin)
                            <p class="font-body-sm text-body-sm text-on-surface-variant mb-md flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px] text-secondary">location_on</span> {{ $product->origin }}
                            </p>
                        @endif

                        <!-- Price -->
                        @if ($product->variants->isNotEmpty())
                            <div class="mt-auto flex items-end justify-between">
                                <span class="font-headline-sm text-[20px] font-bold text-primary">
                                    Rp {{ number_format($product->variants->min('selling_price'), 0, ',', '.') }}
                                </span>
                            </div>
                        @endif

                        <!-- CTA Button -->
                        <a href="{{ route('product.detail', $product) }}" class="w-full mt-sm py-xs border border-primary text-primary rounded-full font-label-md text-label-md hover:bg-primary-container hover:text-white transition-colors text-center block">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-xl">
                    <span class="material-symbols-outlined text-[64px] text-outline mb-md" style="font-variation-settings: 'FILL' 0;">search_off</span>
                    <p class="font-body-md text-body-md text-on-surface-variant">Tidak ada produk ditemukan.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($products->hasPages())
            <div class="mt-lg flex justify-center items-center gap-sm">
                {{ $products->links()->replaceClasses([
                    'active' => 'w-10 h-10 rounded-full bg-primary-container text-on-primary font-label-md',
                    'default' => 'w-10 h-10 rounded-full border border-outline-variant hover:bg-surface-variant font-body-sm',
                ]) }}
            </div>
        @endif
    </main>

    <!-- Seller CTA Banner -->
    <section class="bg-primary-container py-xl relative overflow-hidden">
        <div class="absolute inset-0 z-0 opacity-10">
            <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA2QRy2HeI8YcxjBo2zsRflgQ9kw8xnID8AF51AQRV2NtdGMJSuRPBQW6UPLwH6jNbOasAaEKb08gWaAxDFnsqs19eDsrQER3Ro0ZG8MryKRQzbaPCI0TG5joLeEB1tNubbyljEG6hunJC_JegdRK-Lw_gblZQOSNEs6QvsnbY2UOPLwy7lD8MkUsv-P84W0kIvJmNKj8yFhLB0HUaFR4eQa6AgcGJQfPlDweK1LjlcaJPAhcNHU8m0PgUuhiVqtjgzEMcrYVNCc0w" alt="">
        </div>
        <div class="max-w-2xl mx-auto text-center relative z-10 px-md">
            <h2 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-on-primary mb-sm">Jadi Mitra Kami</h2>
            <p class="font-body-lg text-body-lg text-on-primary/80 mb-lg">Mulai bisnis kopi Anda dengan Kopi Miring. Tanpa modal besar, tanpa ribet roasting.</p>
            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-[#C8892A] text-white font-label-md px-lg py-sm rounded-full hover:bg-[#b07825] transition-all shadow-lg">
                Daftar Jadi Seller
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>
    </section>

    <script>
        function selectPill(btn, value) {
            // Determine if it's a category or weight pill
            const isWeight = ['250g', '500g', '1kg'].includes(value);
            const inputId = isWeight ? 'weightInput' : 'categoryInput';

            // Update hidden input
            document.getElementById(inputId).value = value;

            // Reset all pills in the same group
            if (isWeight) {
                document.querySelectorAll('.pill').forEach(pill => {
                    const pillValue = pill.getAttribute('onclick')?.match(/'([^']+)'\)$/)?.[1] || '';
                    if (['250g', '500g', '1kg'].includes(pillValue)) {
                        pill.className = pill.className.replace('bg-primary-container text-on-primary', 'bg-surface border border-outline-variant text-on-surface-variant');
                    }
                });
            } else {
                document.querySelectorAll('.pill').forEach(pill => {
                    const pillValue = pill.getAttribute('onclick')?.match(/'([^']+)'\)$/)?.[1] || '';
                    if (!['250g', '500g', '1kg'].includes(pillValue)) {
                        pill.className = pill.className.replace('bg-primary-container text-on-primary', 'bg-surface border border-outline-variant text-on-surface-variant');
                    }
                });
            }

            // Activate selected pill
            btn.className = btn.className.replace('bg-surface border border-outline-variant text-on-surface-variant', 'bg-primary-container text-on-primary');

            // Submit form
            document.getElementById('catalogForm').submit();
        }

        function setView(view) {
            const grid = document.getElementById('productGrid');
            const gridBtn = document.getElementById('gridViewBtn');
            const listBtn = document.getElementById('listViewBtn');

            if (view === 'grid') {
                grid.className = 'grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter';
                gridBtn.classList.add('bg-surface-container-lowest', 'shadow-sm', 'text-primary');
                listBtn.classList.remove('bg-surface-container-lowest', 'shadow-sm', 'text-primary');
                listBtn.classList.add('text-outline');
            } else {
                grid.className = 'grid grid-cols-1 gap-md';
                listBtn.classList.add('bg-surface-container-lowest', 'shadow-sm', 'text-primary');
                gridBtn.classList.remove('bg-surface-container-lowest', 'shadow-sm', 'text-primary');
                gridBtn.classList.add('text-outline');
            }
        }
    </script>
</x-layout.public>
