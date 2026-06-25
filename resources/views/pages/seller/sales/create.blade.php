<x-layout.seller title="Input Penjualan">
    <style>
        .ambient-shadow { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .ambient-shadow-hover:hover { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
    </style>

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="flex text-body-sm text-on-surface-variant mb-md">
        <ol class="inline-flex items-center space-x-2">
            <li class="inline-flex items-center">
                <a href="{{ route('seller.dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
            </li>
            <li>
                <div class="flex items-center">
                    <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                    <a href="{{ route('seller.sales.history') }}" class="hover:text-primary transition-colors">Penjualan</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                    <span class="text-primary font-medium">Input Baru</span>
                </div>
            </li>
        </ol>
    </nav>

    {{-- Page Header --}}
    <div class="flex justify-between items-end mb-lg">
        <div>
            <h2 class="font-headline-md text-headline-md text-on-surface mb-xs">Input Penjualan Baru</h2>
            <p class="text-body-md text-on-surface-variant">Catat transaksi penjualan manual untuk persediaan Anda.</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-surface-container-lowest rounded-xl ambient-shadow p-md md:p-lg max-w-[720px] mx-auto border border-outline-variant/30">
        <form action="{{ route('seller.sales.store') }}" method="POST" class="space-y-lg">
            @csrf

            {{-- Section 1: Pilih Produk --}}
            <section class="mb-lg">
                <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                    <span class="material-symbols-outlined text-secondary">inventory</span>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">1. Pilih Produk</h3>
                </div>
                <div class="space-y-md">
                    <div x-data="{ selected: null }" class="grid grid-cols-1 sm:grid-cols-2 gap-sm">
                        @forelse ($products as $product)
                            <label
                                class="p-4 rounded-lg border cursor-pointer transition-all"
                                :class="selected == {{ $product->id }} ? 'border-accent bg-accent/5 ambient-shadow' : 'border-outline-variant/30 hover:border-outline-variant'"
                            >
                                <input type="radio" name="product_id" value="{{ $product->id }}" class="sr-only" x-model="selected">
                                <p class="font-label-md text-label-md">{{ $product->name }}</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $product->origin ?? 'Indonesia' }}</p>
                                @if ($product->variants->isNotEmpty())
                                    <p class="font-label-sm text-label-sm text-accent mt-sm">Mulai Rp {{ number_format($product->variants->min('selling_price'), 0, ',', '.') }}</p>
                                @endif
                            </label>
                        @empty
                            <p class="col-span-full text-center font-body-sm text-body-sm text-on-surface-variant py-md">Tidak ada produk tersedia.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- Section 2: Detail Transaksi --}}
            <section class="mb-lg">
                <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                    <span class="material-symbols-outlined text-secondary">receipt_long</span>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">2. Detail Transaksi</h3>
                </div>
                <div class="space-y-md">
                    <x-ui.select
                        name="variant_id"
                        label="Pilih Varian"
                        :options="$products->flatMap(fn($p) => $p->variants->map(fn($v) => ['value' => $v->id, 'label' => "{$p->name} - {$v->weight_grams}g (Stok: {$v->stock_quantity})", 'data-product' => $p->name])->toArray())"
                        placeholder="Pilih varian..."
                        required
                    />
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                        <x-ui.input name="quantity" label="Kuantitas" type="number" placeholder="10" required />
                        <x-ui.input name="sale_date" label="Tanggal Penjualan" type="date" :value="now()->toDateString()" required />
                    </div>
                    <x-ui.input name="notes" label="Catatan (opsional)" placeholder="Catatan penjualan..." />
                </div>
            </section>

            {{-- Section 3: Ringkasan --}}
            <section class="mb-lg">
                <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                    <span class="material-symbols-outlined text-secondary">analytics</span>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">3. Ringkasan</h3>
                </div>
                <div class="bg-surface-container-low p-md rounded-lg border border-outline-variant/50">
                    <div class="space-y-sm">
                        <div class="flex justify-between py-2 border-b border-outline-variant/20">
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Subtotal</span>
                            <span class="font-label-md text-label-md">-</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="font-label-md text-label-md text-primary">Total</span>
                            <span class="font-label-md text-label-md text-accent">-</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Action Buttons --}}
            <div class="flex justify-end gap-sm">
                <x-ui.button variant="ghost" :tag="'a'" :href="route('seller.dashboard')">Batal</x-ui.button>
                <x-ui.button variant="primary" type="submit">
                    <x-icon name="save" class="text-[18px]" />
                    Simpan Penjualan
                </x-ui.button>
            </div>
        </form>
    </div>
</x-layout.seller>
