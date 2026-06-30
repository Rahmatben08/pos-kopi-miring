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
                    <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Kopi Miring, saya tertarik memesan produk: ' . $product->name) }}" target="_blank" rel="noopener noreferrer" class="flex-1 h-[50px] bg-primary-container text-white rounded flex items-center justify-center gap-2 hover:bg-primary transition-colors font-label-md shadow-sm text-center">
                        <span class="material-symbols-outlined text-[20px]">chat</span>
                        Pesan via WhatsApp
                    </a>
                    <button onclick="shareProduct()" class="h-[50px] px-6 bg-transparent text-primary-container border border-primary-container rounded flex items-center justify-center gap-2 hover:bg-surface-container-low transition-colors font-label-md">
                        <span class="material-symbols-outlined text-[20px]">share</span>
                        Bagikan Produk
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Share Modal (Custom Fallback) -->
    <div id="shareModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm opacity-0 transition-opacity duration-300">
        <div class="bg-surface w-full max-w-sm rounded-2xl p-6 shadow-level-3 transform scale-95 transition-transform duration-300 mx-4" id="shareModalContent">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-headline-sm text-headline-sm text-primary">Bagikan Produk</h3>
                <button onclick="closeShareModal()" class="text-on-surface-variant hover:text-error transition-colors rounded-full p-1 hover:bg-error/10">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <div class="flex justify-between items-center gap-2 mb-6 px-2">
                {{-- WhatsApp --}}
                <a href="https://wa.me/?text={{ urlencode('Cek ' . $product->name . ' dari Kopi Miring! ' . request()->url()) }}" target="_blank" class="flex flex-col items-center gap-2 hover:-translate-y-1 transition-transform w-[60px]">
                    <div class="w-12 h-12 rounded-full text-white flex items-center justify-center shadow-sm" style="background-color: #25D366;">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.82 9.82 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-on-surface">WhatsApp</span>
                </a>
                
                {{-- Facebook --}}
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="flex flex-col items-center gap-2 hover:-translate-y-1 transition-transform w-[60px]">
                    <div class="w-12 h-12 rounded-full text-white flex items-center justify-center shadow-sm" style="background-color: #1877F2;">
                        <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-on-surface">Facebook</span>
                </a>
                
                {{-- X / Twitter --}}
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode('Cek ' . $product->name . ' dari Kopi Miring!') }}" target="_blank" class="flex flex-col items-center gap-2 hover:-translate-y-1 transition-transform w-[60px]">
                    <div class="w-12 h-12 rounded-full text-white flex items-center justify-center shadow-sm" style="background-color: #000000;">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-on-surface">Twitter</span>
                </a>
                
                {{-- Copy Link --}}
                <button onclick="copyShareLink()" class="flex flex-col items-center gap-2 hover:-translate-y-1 transition-transform w-[60px]">
                    <div class="w-12 h-12 rounded-full bg-surface-container text-on-surface flex items-center justify-center border border-outline-variant shadow-sm" id="copyIconContainer">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" id="copySvg">
                            <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-on-surface" id="copyText">Salin</span>
                </button>
            </div>
            
            <div class="bg-surface-container-lowest p-3 rounded-lg border border-outline-variant flex items-center gap-3">
                <input type="text" readonly value="{{ request()->url() }}" class="flex-1 bg-transparent border-none outline-none text-xs text-on-surface-variant" id="shareUrlInput">
            </div>
        </div>
    </div>

    <script>
        const shareModal = document.getElementById('shareModal');
        const shareModalContent = document.getElementById('shareModalContent');

        function shareProduct() {
            // Deteksi device: Jika mobile, coba pakai native share
            if (navigator.share && /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                navigator.share({
                    title: '{{ $product->name }} - Kopi Miring',
                    text: 'Cek {{ $product->name }} dari Kopi Miring, kualitas premium!',
                    url: window.location.href
                }).catch(err => {
                    console.error('Native share error:', err);
                    openCustomModal(); // Fallback jika user cancel atau gagal
                });
            } else {
                // Di Desktop (Windows/Mac) langsung buka Custom Modal
                openCustomModal();
            }
        }

        function openCustomModal() {
            shareModal.classList.remove('hidden');
            shareModal.classList.add('flex');
            // Sedikit delay agar transisi CSS jalan
            setTimeout(() => {
                shareModal.classList.remove('opacity-0');
                shareModalContent.classList.remove('scale-95');
                shareModalContent.classList.add('scale-100');
            }, 10);
        }

        function closeShareModal() {
            shareModal.classList.add('opacity-0');
            shareModalContent.classList.remove('scale-100');
            shareModalContent.classList.add('scale-95');
            setTimeout(() => {
                shareModal.classList.add('hidden');
                shareModal.classList.remove('flex');
            }, 300);
        }

        function copyShareLink() {
            const input = document.getElementById('shareUrlInput');
            const iconContainer = document.getElementById('copyIconContainer');
            const text = document.getElementById('copyText');
            
            const originalSvg = iconContainer.innerHTML;
            
            navigator.clipboard.writeText(input.value).then(() => {
                iconContainer.innerHTML = '<span class="material-symbols-outlined text-success" style="color: #137333;">check</span>';
                text.innerText = 'Tersalin!';
                
                setTimeout(() => {
                    iconContainer.innerHTML = originalSvg;
                    text.innerText = 'Salin';
                }, 2000);
            });
        }

        // Tutup modal jika klik area luar
        shareModal.addEventListener('click', function(e) {
            if (e.target === shareModal) {
                closeShareModal();
            }
        });
    </script>
</x-layout.public>
