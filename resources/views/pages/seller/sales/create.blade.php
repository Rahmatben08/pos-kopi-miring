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
                        @php
                            $uniqueProducts = $sellerStocks->map(fn($s) => $s->variant->product)->unique('id');
                        @endphp
                        @forelse ($uniqueProducts as $product)
                            <label
                                class="p-4 rounded-lg border cursor-pointer transition-all"
                                :class="selected == {{ $product->id }} ? 'border-accent bg-accent/5 ambient-shadow' : 'border-outline-variant/30 hover:border-outline-variant'"
                            >
                                <input type="radio" name="product_id" value="{{ $product->id }}" class="sr-only" x-model="selected">
                                <p class="font-label-md text-label-md">{{ $product->name }}</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $product->origin ?? 'Indonesia' }}</p>
                            </label>
                        @empty
                            <p class="col-span-full text-center font-body-sm text-body-sm text-on-surface-variant py-md">Anda belum memiliki stok produk untuk dijual.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- Section 2: Detail Transaksi --}}
            <section class="mb-lg" x-data="{
                items: [{ variant_id: '', quantity: 1 }],
                addItem() {
                    this.items.push({ variant_id: '', quantity: 1 });
                },
                removeItem(index) {
                    if(this.items.length > 1) {
                        this.items.splice(index, 1);
                    }
                }
            }">
                <div class="flex items-center justify-between mb-md border-b border-surface-variant pb-xs">
                    <div class="flex items-center gap-sm">
                        <span class="material-symbols-outlined text-secondary">receipt_long</span>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface">2. Detail Transaksi</h3>
                    </div>
                    <button type="button" @click="addItem" class="text-sm text-primary hover:text-primary-container font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">add</span> Tambah Item
                    </button>
                </div>
                
                <div class="space-y-md">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-md p-4 bg-surface-container-lowest border border-outline-variant/50 rounded-lg relative">
                            <div class="md:col-span-7">
                                <label class="block font-label-md text-label-md text-on-surface mb-2">Pilih Varian</label>
                                <select x-bind:name="`items[${index}][variant_id]`" x-model="item.variant_id" required class="w-full bg-surface-container-low border border-outline-variant rounded-md px-4 py-2 focus:ring-1 focus:ring-primary">
                                    <option value="">Pilih varian...</option>
                                    @foreach($sellerStocks as $s)
                                        <option value="{{ $s->variant->id }}">{{ $s->variant->product->name }} - {{ $s->variant->weight_grams }}g (Stok: {{ $s->quantity }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-4">
                                <label class="block font-label-md text-label-md text-on-surface mb-2">Kuantitas</label>
                                <input type="number" x-bind:name="`items[${index}][quantity]`" x-model="item.quantity" min="1" required class="w-full bg-surface-container-low border border-outline-variant rounded-md px-4 py-2 focus:ring-1 focus:ring-primary">
                            </div>
                            <div class="md:col-span-1 flex items-end justify-end">
                                <button type="button" @click="removeItem(index)" class="p-2 text-error hover:bg-error-container rounded-md transition-colors" x-show="items.length > 1">
                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                </button>
                            </div>
                        </div>
                    </template>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-md mt-4">
                        <x-ui.input name="sale_date" label="Tanggal Penjualan" type="date" :value="now()->toDateString()" required />
                        <x-ui.input name="notes" label="Catatan (opsional)" placeholder="Catatan penjualan..." />
                    </div>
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
            <div class="flex flex-wrap justify-end gap-sm">
                <x-ui.button variant="ghost" :tag="'a'" :href="route('seller.dashboard')">Batal</x-ui.button>
                <x-ui.button variant="primary" type="submit">
                    <x-icon name="save" class="text-[18px]" />
                    Simpan Penjualan
                </x-ui.button>
            </div>
        </form>
    </div>
</x-layout.seller>
