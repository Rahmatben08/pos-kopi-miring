<?php if (isset($component)) { $__componentOriginal1379e4d4964fcbb6b7d71a5929b76043 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1379e4d4964fcbb6b7d71a5929b76043 = $attributes; } ?>
<?php $component = App\View\Components\Layout\PublicLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.public'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout\PublicLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Beranda']); ?>
    <style>
        .parallax-bg {
            background-attachment: scroll;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        @media (min-width: 768px) {
            .parallax-bg {
                background-attachment: fixed;
            }
        }
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        .bg-pattern-overlay {
            position: absolute;
            inset: 0;
            background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCrrr6bWFnw1ZwlVdsj4eEAPkoqD0i7q2KjdrdhyAttwd63xs6vrkHfaeH1V5E6JrvVNNgQg3gAwOpSEMS2C1woSlQMvWq5LYyEAd3z7nc1ZtZDgLuR9fZWkJWiEkEJyaqbFgcpt7oOVDrgKJ425qrSI3d6DgnKkod5kM5MMnnoAP294J4bAz0pfxNlH-YsC0U8Fr0lJgwCmV0r2uBDnW8M--B83rXk-Xsl4c5sLaHAr8LX3fp2WBRY2RAZIcfzbsI1QHT-08hv0eY');
            background-repeat: repeat;
            background-size: 300px;
            opacity: 0.15;
            mix-blend-mode: multiply;
            pointer-events: none;
            z-index: 0;
        }
        .glass-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.95) 0%, rgba(245, 236, 215, 0.4) 100%);
            backdrop-filter: blur(10px);
            box-shadow: 0px 10px 40px rgba(61, 28, 2, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(200, 137, 42, 0.15);
        }
        .feature-card {
            background: linear-gradient(180deg, #ffffff 0%, rgba(253, 248, 245, 0.8) 100%);
            box-shadow: 0px 8px 24px rgba(61, 28, 2, 0.06);
            border: 1px solid rgba(200, 137, 42, 0.2);
        }
        .hide-scroll::-webkit-scrollbar {
            display: none;
        }
        .hide-scroll {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <!-- HERO SECTION -->
    <section class="relative h-screen flex items-center justify-center parallax-bg overflow-hidden border-b-4 border-[#C8892A]" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAnN8bSreoKj5oLHHd467fPNX-Cr3rbPHaOW0VCH7cVBR_skRdSOORXTtqCsPfsfpVZfuEfNhXDXePKtY5dT7XMbr7w4PFcO6LPPr72uwG3OQMwBUztoG54HJkvJYVSdY7AR9VNK1ZMSeRXRbHJ1EtLcg2CJ7W1QPYd6YNbLf7Q-vFt5zl8HkV7c1jX2ghRI-_TN3AGbLpgnkhaKmfjphYty8GxBQ6fsByK39Krqjmg6qQgWtn_Qt5V7j1VI6aMkpJP4JXj174U82c');">
        <div class="absolute inset-0 bg-primary/60 z-0"></div>
        <div class="relative z-10 text-center px-margin-mobile md:px-margin-desktop max-w-3xl mx-auto mt-10 sm:mt-16 md:mt-20 reveal active">
            <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-on-primary mb-md drop-shadow-lg">
                Kopi Asli, Harga Miring
            </h1>
            <p class="font-body-lg text-body-lg text-surface-container-highest mb-lg max-w-xl mx-auto">
                Sistem distribusi kopi titipan yang transparan dan profesional. Elevate your local coffee business with our premium beans.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-md">
                <a href="<?php echo e(route('register')); ?>" class="bg-[#C8892A] text-on-primary font-label-md text-label-md px-lg py-sm rounded-full hover:bg-[#b07825] transition-all w-full sm:w-auto text-center shadow-lg shadow-[#C8892A]/20 border border-[#C8892A]">
                    Bergabung Jadi Seller
                </a>
                <a href="<?php echo e(route('catalog')); ?>" class="border border-on-primary text-on-primary font-label-md text-label-md px-lg py-sm rounded-full hover:bg-on-primary/10 hover:border-[#C8892A] hover:text-[#C8892A] transition-all w-full sm:w-auto text-center">
                    Lihat Katalog
                </a>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="py-xl px-margin-mobile md:px-margin-desktop bg-surface-container-lowest relative">
        <div class="bg-pattern-overlay"></div>
        <div class="max-w-container-max mx-auto relative z-10">
            <div class="text-center mb-xl reveal">
                <h2 class="font-headline-md text-headline-md text-primary mb-sm">Bagaimana Sistem Kerjanya?</h2>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto">Simple, transparent, and built for your success. We handle the roast, you handle the community.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
                <!-- Step 1 -->
                <div class="text-center reveal feature-card p-lg rounded-xl">
                    <div class="w-20 h-20 mx-auto border-2 border-[#C8892A]/40 rounded-full flex items-center justify-center mb-md bg-[#C8892A]/10 text-[#C8892A] shadow-inner">
                        <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'wght' 300;">inventory_2</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-xs">1. Terima Stok Titipan</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">We deliver freshly roasted beans directly to your location, ready for your customers.</p>
                </div>
                <!-- Step 2 -->
                <div class="text-center reveal feature-card p-lg rounded-xl" style="transition-delay: 100ms;">
                    <div class="w-20 h-20 mx-auto border-2 border-[#C8892A]/40 rounded-full flex items-center justify-center mb-md bg-[#C8892A]/10 text-[#C8892A] shadow-inner">
                        <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'wght' 300;">point_of_sale</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-xs">2. Jual &amp; Input Data</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Sell to your local community and easily log sales through our simple partner portal.</p>
                </div>
                <!-- Step 3 -->
                <div class="text-center reveal feature-card p-lg rounded-xl" style="transition-delay: 200ms;">
                    <div class="w-20 h-20 mx-auto border-2 border-[#C8892A]/40 rounded-full flex items-center justify-center mb-md bg-[#C8892A]/10 text-[#C8892A] shadow-inner">
                        <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'wght' 300;">account_balance_wallet</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-xs">3. Setor Uang ke Admin</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Seamlessly remit the wholesale cost while keeping your well-earned profit margins.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION DIVIDER -->
    <div class="flex justify-center items-center gap-3 py-8 bg-surface relative z-10 text-[#C8892A]/60">
        <span class="w-24 h-px bg-gradient-to-r from-transparent to-[#C8892A]/50"></span>
        <span class="material-symbols-outlined text-sm">eco</span>
        <span class="material-symbols-outlined text-lg">coffee_maker</span>
        <span class="material-symbols-outlined text-sm">eco</span>
        <span class="w-24 h-px bg-gradient-to-l from-transparent to-[#C8892A]/50"></span>
    </div>

    <!-- PRODUCT HIGHLIGHT -->
    <section class="py-xl bg-surface relative" id="katalog">
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop relative z-10">
            <div class="flex items-center justify-center gap-sm mb-lg reveal">
                <span class="h-px bg-[#C8892A] w-16 opacity-50"></span>
                <span class="material-symbols-outlined text-[#C8892A] text-sm">coffee</span>
                <h2 class="font-headline-md text-headline-md text-primary text-center">Koleksi Unggulan Kopi Miring</h2>
                <span class="material-symbols-outlined text-[#C8892A] text-sm">coffee</span>
                <span class="h-px bg-[#C8892A] w-16 opacity-50"></span>
            </div>

            <!-- Horizontal Scrollable Carousel -->
            <div class="flex overflow-x-auto gap-gutter pb-md hide-scroll reveal snap-x p-4 -mx-4 md:p-8 md:-mx-8">
                <?php $__empty_1 = true; $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="min-w-[280px] md:min-w-[320px] glass-card rounded-xl overflow-hidden flex-shrink-0 snap-center group">
                        <!-- Product Image -->
                        <div class="h-48 overflow-hidden relative">
                            <?php if($product->primaryImage): ?>
                                <img src="<?php echo e(str_starts_with($product->primaryImage->path, 'http') ? $product->primaryImage->path : Storage::url($product->primaryImage->path)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full bg-surface-container flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[64px] text-outline" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                                </div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                            <!-- Roast Badge -->
                            <?php if($product->roast_level): ?>
                                <span class="absolute top-sm right-sm bg-surface-container/90 backdrop-blur text-primary font-label-sm px-3 py-1 rounded-full shadow-sm border border-[#C8892A]/20">
                                    <?php echo e(ucfirst($product->roast_level->value)); ?> Roast
                                </span>
                            <?php endif; ?>

                            <!-- New Badge -->
                            <?php if($product->created_at->diffInDays(now()) <= 7): ?>
                                <span class="absolute top-sm left-sm bg-[#C8892A] text-on-primary font-label-sm px-3 py-1 rounded-full shadow-md">Baru</span>
                            <?php endif; ?>
                        </div>

                        <!-- Product Info -->
                        <div class="p-md relative">
                            <h3 class="font-headline-sm text-headline-sm text-primary mb-xs"><?php echo e($product->name); ?></h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mb-sm"><?php echo e($product->description ?? 'Premium Indonesian coffee'); ?></p>
                            <div class="flex justify-between items-center mt-md">
                                <?php if($product->variants->isNotEmpty()): ?>
                                    <span class="font-label-md text-label-md text-primary">
                                        Rp <?php echo e(number_format($product->variants->min('selling_price'), 0, ',', '.')); ?>

                                        <span class="text-xs text-outline font-normal">/ <?php echo e($product->variants->first()->weight_label ?? '250g'); ?></span>
                                    </span>
                                <?php endif; ?>
                                <a href="<?php echo e(route('product.detail', $product)); ?>" class="text-[#C8892A] hover:text-primary transition-colors font-label-md flex items-center gap-1 group-hover:translate-x-1 duration-300">
                                    Lihat Detail
                                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <!-- Fallback static cards if no products -->
                    <div class="min-w-[280px] md:min-w-[320px] glass-card rounded-xl overflow-hidden flex-shrink-0 snap-center group">
                        <div class="h-48 overflow-hidden relative bg-surface-container"></div>
                        <div class="p-md"><p class="font-body-sm text-on-surface-variant">Belum ada produk.</p></div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="text-center mt-lg">
                <a href="<?php echo e(route('catalog')); ?>" class="inline-flex items-center gap-2 font-label-md border border-outline text-on-surface hover:bg-surface-container-low px-6 py-3 rounded-lg transition-colors">
                    Lihat Semua Produk
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    <!-- STATISTICS BAR -->
    <section class="bg-primary-container py-lg px-margin-mobile md:px-margin-desktop text-on-primary relative border-t-2 border-[#C8892A]/30 shadow-inner">
        <div class="absolute inset-0 bg-[url('https://lh3.googleusercontent.com/aida-public/AB6AXuCrrr6bWFnw1ZwlVdsj4eEAPkoqD0i7q2KjdrdhyAttwd63xs6vrkHfaeH1V5E6JrvVNNgQg3gAwOpSEMS2C1woSlQMvWq5LYyEAd3z7nc1ZtZDgLuR9fZWkJWiEkEJyaqbFgcpt7oOVDrgKJ425qrSI3d6DgnKkod5kM5MMnnoAP294J4bAz0pfxNlH-YsC0U8Fr0lJgwCmV0r2uBDnW8M--B83rXk-Xsl4c5sLaHAr8LX3fp2WBRY2RAZIcfzbsI1QHT-08hv0eY')] opacity-5 mix-blend-overlay"></div>
        <div class="max-w-container-max mx-auto grid grid-cols-2 md:grid-cols-4 gap-md text-center divide-x divide-[#C8892A]/20 relative z-10">
            <div class="reveal">
                <p class="font-display-lg text-display-lg text-[#C8892A] mb-xs drop-shadow"><?php echo e(number_format(\App\Models\User::where('role', 'seller')->count())); ?>+</p>
                <p class="font-label-sm text-label-sm uppercase tracking-wider opacity-80 text-[#F5ECD7]">Seller Aktif</p>
            </div>
            <div class="reveal" style="transition-delay: 100ms;">
                <p class="font-display-lg text-display-lg text-[#C8892A] mb-xs drop-shadow"><?php echo e(number_format(\App\Models\Product::count())); ?>+</p>
                <p class="font-label-sm text-label-sm uppercase tracking-wider opacity-80 text-[#F5ECD7]">Varian Produk</p>
            </div>
            <div class="reveal" style="transition-delay: 200ms;">
                <p class="font-display-lg text-display-lg text-[#C8892A] mb-xs drop-shadow">98%</p>
                <p class="font-label-sm text-label-sm uppercase tracking-wider opacity-80 text-[#F5ECD7]">Kepuasan Seller</p>
            </div>
            <div class="reveal" style="transition-delay: 300ms;">
                <p class="font-display-lg text-display-lg text-[#C8892A] mb-xs drop-shadow"><?php echo e(now()->year - 2021); ?> Thn</p>
                <p class="font-label-sm text-label-sm uppercase tracking-wider opacity-80 text-[#F5ECD7]">Berpengalaman</p>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="py-xl px-margin-mobile md:px-margin-desktop bg-surface-container-lowest overflow-hidden relative">
        <div class="bg-pattern-overlay opacity-20"></div>
        <div class="max-w-container-max mx-auto relative z-10">
            <div class="text-center mb-xl reveal">
                <h2 class="font-headline-md text-headline-md text-primary mb-sm">Cerita Mitra Kami</h2>
            </div>

            <!-- BENTO GRID for Testimonials -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-md md:gap-lg max-w-5xl mx-auto">
                <!-- Card 1 - Large (spans 2 columns) -->
                <div class="glass-card p-md md:p-lg rounded-2xl reveal md:col-span-2 bg-surface/80 relative overflow-hidden shadow-xl">
                    <div class="absolute top-0 right-0 p-4 opacity-5 text-[#C8892A]">
                        <span class="material-symbols-outlined text-8xl">format_quote</span>
                    </div>
                    <div class="flex items-center gap-xs text-[#C8892A] mb-md">
                        <?php for($i = 0; $i < 5; $i++): ?>
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                        <?php endfor; ?>
                    </div>
                    <p class="font-body-lg text-body-lg text-primary mb-lg relative z-10 italic">
                        "Sistem titip jual dari Kopi Miring sangat membantu kedai kecil saya. Kualitas kopinya premium, tapi harganya sangat bersahabat. Pelanggan saya selalu puas."
                    </p>
                    <div class="flex items-center gap-sm mt-auto">
                        <div class="w-14 h-14 rounded-full overflow-hidden border-2 border-[#C8892A] shadow-sm bg-surface-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-[32px] text-outline">person</span>
                        </div>
                        <div>
                            <p class="font-label-md text-label-md text-primary">Budi Santoso</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Pemilik Kedai Sudut</p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 - Small -->
                <div class="glass-card p-md rounded-2xl reveal bg-surface-container-low/80 flex flex-col shadow-lg border border-[#C8892A]/20">
                    <div class="flex items-center gap-xs text-[#C8892A] mb-sm">
                        <?php for($i = 0; $i < 5; $i++): ?>
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                        <?php endfor; ?>
                    </div>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-md flex-grow italic">
                        "Distribusi lancar dan transparan. Nggak pusing mikirin roasting sendiri, cukup fokus jualan aja."
                    </p>
                    <div class="flex items-center gap-sm mt-auto border-t border-[#C8892A]/10 pt-sm">
                        <div class="w-12 h-12 rounded-full overflow-hidden border border-[#C8892A]/50 shadow-sm bg-surface-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-[24px] text-outline">person</span>
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm text-primary">Siti Aminah</p>
                            <p class="text-xs text-on-surface-variant">Kopi Keliling</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Seller CTA Banner -->
    <section class="py-xl bg-primary-container relative overflow-hidden">
        <div class="absolute inset-0 z-0 opacity-10">
            <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA2QRy2HeI8YcxjBo2zsRflgQ9kw8xnID8AF51AQRV2NtdGMJSuRPBQW6UPLwH6jNbOasAaEKb08gWaAxDFnsqs19eDsrQER3Ro0ZG8MryKRQzbaPCI0TG5joLeEB1tNubbyljEG6hunJC_JegdRK-Lw_gblZQOSNEs6QvsnbY2UOPLwy7lD8MkUsv-P84W0kIvJmNKj8yFhLB0HUaFR4eQa6AgcGJQfPlDweK1LjlcaJPAhcNHU8m0PgUuhiVqtjgzEMcrYVNCc0w" alt="">
        </div>
        <div class="max-w-2xl mx-auto text-center relative z-10 px-md reveal">
            <h2 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-on-primary mb-sm">Jadi Mitra Kami</h2>
            <p class="font-body-lg text-body-lg text-on-primary/80 mb-lg">Mulai bisnis kopi Anda dengan Kopi Miring. Tanpa modal besar, tanpa ribet roasting.</p>
            <a href="<?php echo e(route('register')); ?>" class="inline-flex items-center gap-2 bg-[#C8892A] text-white font-label-md px-lg py-sm rounded-full hover:bg-[#b07825] transition-all shadow-lg">
                Daftar Sekarang
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reveals = document.querySelectorAll('.reveal');
            function revealOnScroll() {
                const windowHeight = window.innerHeight;
                reveals.forEach(function(el) {
                    const elementTop = el.getBoundingClientRect().top;
                    if (elementTop < windowHeight - 100) {
                        el.classList.add('active');
                    }
                });
            }
            window.addEventListener('scroll', revealOnScroll);
            revealOnScroll();
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1379e4d4964fcbb6b7d71a5929b76043)): ?>
<?php $attributes = $__attributesOriginal1379e4d4964fcbb6b7d71a5929b76043; ?>
<?php unset($__attributesOriginal1379e4d4964fcbb6b7d71a5929b76043); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1379e4d4964fcbb6b7d71a5929b76043)): ?>
<?php $component = $__componentOriginal1379e4d4964fcbb6b7d71a5929b76043; ?>
<?php unset($__componentOriginal1379e4d4964fcbb6b7d71a5929b76043); ?>
<?php endif; ?>
<?php /**PATH /Users/user/Projects/pos-kopi-miring/resources/views/pages/public/home.blade.php ENDPATH**/ ?>