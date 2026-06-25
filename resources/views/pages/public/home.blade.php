<x-layout.public title="Beranda">
    <section class="bg-primary text-white py-xl">
        <div class="max-w-container-max mx-auto px-md">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-lg items-center">
                <div>
                    <h1 class="font-display-lg text-display-lg text-white mb-md">
                        Secangkir <span class="text-brand-accent">Cerita</span>, Secangkir Kopi
                    </h1>
                    <p class="font-body-lg text-body-lg text-white/80 mb-lg">
                        Menghubungkan petani kopi nusantara dengan para penikmat kopi di seluruh Indonesia. Kopi berkualitas langsung dari sumbernya.
                    </p>
                    <div class="flex gap-sm">
                        <x-ui.button :tag="'a'" :href="route('catalog')" variant="primary" size="lg">
                            <x-icon name="shopping_bag" class="text-[20px]" :filled="true" />
                            Jelajahi Katalog
                        </x-ui.button>
                        <x-ui.button :tag="'a'" :href="route('register')" variant="outline" size="lg" class="!border-white/30 !text-white hover:!bg-white/10">
                            Daftar Seller
                        </x-ui.button>
                    </div>
                </div>
                <div class="hidden lg:flex justify-center">
                    <div class="w-80 h-80 rounded-full bg-brand-accent/20 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[120px] text-brand-accent" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-xl bg-surface">
        <div class="max-w-container-max mx-auto px-md">
            <div class="text-center mb-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-sm">Cara Kerja Kami</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Tiga langkah sederhana untuk menikmati kopi terbaik</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
                <x-card padding="lg" class="text-center">
                    <div class="w-16 h-16 rounded-full bg-brand-accent/10 flex items-center justify-center mx-auto mb-md">
                        <x-icon name="coffee_maker" class="text-[32px] text-brand-accent" :filled="true" />
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-sm">Pilih Kopi</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Jelajahi berbagai varian kopi pilihan dari seluruh nusantara</p>
                </x-card>
                <x-card padding="lg" class="text-center">
                    <div class="w-16 h-16 rounded-full bg-brand-accent/10 flex items-center justify-center mx-auto mb-md">
                        <x-icon name="local_shipping" class="text-[32px] text-brand-accent" :filled="true" />
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-sm">Pengiriman Cepat</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Kopi dikirim langsung dari roastery ke tangan Anda</p>
                </x-card>
                <x-card padding="lg" class="text-center">
                    <div class="w-16 h-16 rounded-full bg-brand-accent/10 flex items-center justify-center mx-auto mb-md">
                        <x-icon name="emoji_food_beverage" class="text-[32px] text-brand-accent" :filled="true" />
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-sm">Nikmati Kopi</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Rasakan cita rasa autentik kopi Indonesia berkualitas</p>
                </x-card>
            </div>
        </div>
    </section>

    <section class="py-xl bg-surface-container-low">
        <div class="max-w-container-max mx-auto px-md">
            <div class="text-center mb-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-sm">Produk Unggulan</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Kopi pilihan terbaik kami</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-md">
                @forelse ($featuredProducts as $product)
                    <x-card hover>
                        <div class="aspect-square bg-surface-container rounded-lg mb-sm flex items-center justify-center overflow-hidden">
                            @if ($product->primaryImage)
                                <img src="{{ Storage::url($product->primaryImage->path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="material-symbols-outlined text-[64px] text-outline" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                            @endif
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-xs">{{ $product->name }}</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mb-sm">{{ $product->origin ?? 'Indonesia' }}</p>
                        @if ($product->variants->isNotEmpty())
                            <p class="font-label-md text-label-md text-brand-accent">
                                Rp {{ number_format($product->variants->min('selling_price'), 0, ',', '.') }} - Rp {{ number_format($product->variants->max('selling_price'), 0, ',', '.') }}
                            </p>
                        @endif
                    </x-card>
                @empty
                    <div class="col-span-full text-center py-lg">
                        <p class="font-body-md text-body-md text-on-surface-variant">Belum ada produk tersedia.</p>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-lg">
                <x-ui.button :tag="'a'" :href="route('catalog')" variant="outline">
                    Lihat Semua Produk
                    <x-icon name="arrow_forward" class="text-[16px]" />
                </x-ui.button>
            </div>
        </div>
    </section>

    <section class="py-xl bg-surface">
        <div class="max-w-container-max mx-auto px-md">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-md text-center">
                <x-card padding="md">
                    <p class="font-display-lg-mobile text-display-lg-mobile text-brand-accent">50+</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Petani Kopi</p>
                </x-card>
                <x-card padding="md">
                    <p class="font-display-lg-mobile text-display-lg-mobile text-brand-accent">100+</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Varian Kopi</p>
                </x-card>
                <x-card padding="md">
                    <p class="font-display-lg-mobile text-display-lg-mobile text-brand-accent">500+</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Seller Aktif</p>
                </x-card>
                <x-card padding="md">
                    <p class="font-display-lg-mobile text-display-lg-mobile text-brand-accent">10K+</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Pelanggan</p>
                </x-card>
            </div>
        </div>
    </section>
</x-layout.public>
