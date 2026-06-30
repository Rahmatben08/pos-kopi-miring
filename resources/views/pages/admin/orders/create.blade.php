<x-layout.admin title="Surat Order">
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-[1200px] w-full mx-auto">
        {{-- Breadcrumbs --}}
        <nav aria-label="Breadcrumb" class="flex text-label-sm font-label-sm text-on-surface-variant mb-md">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-primary transition-colors">Surat Order</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                        <span class="text-primary font-medium">Buat Baru</span>
                    </div>
                </li>
            </ol>
        </nav>

        {{-- Page Header --}}
        <div class="mb-lg">
            <h2 class="font-headline-md text-headline-md text-primary mb-xs">Buat Surat Order</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">Isi detail pengiriman dan daftar produk untuk delivery order baru.</p>
        </div>

        <form action="{{ route('admin.orders.store') }}" method="POST">
            @csrf
            {{-- Form Sections Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-md mb-lg">
                {{-- Section 1: Informasi Pengiriman (Left Column) --}}
                <section class="lg:col-span-7 bg-surface-container-lowest rounded-xl p-md shadow-level-1 hover:shadow-level-2 transition-shadow duration-300 border border-outline-variant/30">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-md pb-xs border-b border-surface-dim">Informasi Pengiriman</h3>
                    <div class="space-y-md">
                        <div class="flex flex-col gap-xs">
                            <label class="font-label-md text-label-md text-on-surface">Pilih Seller</label>
                            <div class="relative">
                                <select name="seller_id" class="w-full appearance-none bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors cursor-pointer" required>
                                    <option disabled selected value="">Pilih mitra seller...</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined absolute right-3 top-3 text-on-surface-variant pointer-events-none">expand_more</span>
                            </div>
                        </div>
                        <div class="flex flex-col gap-xs">
                            <label class="font-label-md text-label-md text-on-surface">Tanggal Pengiriman</label>
                            <div class="relative">
                                <input name="shipping_date" class="w-full bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" type="date"/>
                            </div>
                        </div>
                        <div class="flex flex-col gap-xs">
                            <label class="font-label-md text-label-md text-on-surface">Alamat Pengiriman</label>
                            <textarea name="shipping_address" class="w-full bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors resize-none placeholder:text-outline" placeholder="Masukkan alamat lengkap pengiriman..." rows="3"></textarea>
                        </div>
                    </div>
                </section>

                {{-- Section 1: Informasi Tambahan (Right Column) --}}
                <section class="lg:col-span-5 bg-surface-container-lowest rounded-xl p-md shadow-level-1 hover:shadow-level-2 transition-shadow duration-300 border border-outline-variant/30">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-md pb-xs border-b border-surface-dim">Informasi Tambahan</h3>
                    <div class="flex flex-col gap-xs h-[calc(100%-3rem)]">
                        <label class="font-label-md text-label-md text-on-surface">Keterangan / Catatan</label>
                        <textarea name="notes" class="w-full flex-1 min-h-[150px] bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors resize-none placeholder:text-outline" placeholder="Tambahkan instruksi khusus untuk kurir atau catatan pesanan..."></textarea>
                    </div>
                </section>
            </div>

            {{-- Section 2: Daftar Produk --}}
            <section class="bg-surface-container-lowest rounded-xl shadow-level-1 hover:shadow-level-2 transition-shadow duration-300 border border-outline-variant/30 overflow-hidden mb-xl" 
                x-data="{ 
                    items: [
                        { id: Date.now(), product_id: '', variant_id: '', quantity: 1, price: 0, total: 0 }
                    ],
                    products: {{ \Illuminate\Support\Js::from($products->map(function($p) {
                        return [
                            'id' => $p->id,
                            'name' => $p->name,
                            'variants' => $p->variants->map(function($v) {
                                return [
                                    'id' => $v->id,
                                    'name' => $v->weight_grams . 'g (Stok: ' . $v->stock_quantity . ')',
                                    'price' => $v->selling_price
                                ];
                            })->values()
                        ];
                    })->values()) }},
                    
                    updateVariantOptions(item) {
                        const product = this.products.find(p => p.id == item.product_id);
                        item.variant_id = '';
                        item.price = 0;
                        item.total = 0;
                        // For Alpine rendering, we use the product's variants
                    },
                    
                    updatePrice(item) {
                        const product = this.products.find(p => p.id == item.product_id);
                        if(product) {
                            const variant = product.variants.find(v => v.id == item.variant_id);
                            item.price = variant ? variant.price : 0;
                        } else {
                            item.price = 0;
                        }
                        this.calculateTotal(item);
                    },
                    
                    calculateTotal(item) {
                        item.total = item.price * Math.max(1, item.quantity);
                    },
                    
                    get grandTotal() {
                        return this.items.reduce((sum, item) => sum + item.total, 0);
                    },
                    
                    formatRupiah(number) {
                        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
                    }
                }">
                <div class="p-md border-b border-surface-dim flex justify-between items-center">
                    <h3 class="font-headline-sm text-headline-sm text-primary">Daftar Produk</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-label-md font-label-md text-on-surface-variant border-b border-outline-variant/50">
                                <th class="p-4 font-semibold w-1/3">Produk</th>
                                <th class="p-4 font-semibold w-1/4">Varian</th>
                                <th class="p-4 font-semibold w-32">Jumlah</th>
                                <th class="p-4 font-semibold w-40">Harga Satuan</th>
                                <th class="p-4 font-semibold w-40">Total</th>
                                <th class="p-4 w-12"></th>
                            </tr>
                        </thead>
                        <tbody id="product-rows">
                            <template x-for="(item, index) in items" :key="item.id">
                                <tr class="border-b border-surface-dim hover:bg-surface/50 transition-colors">
                                    <td class="p-4">
                                        <select x-model="item.product_id" :name="`items[${index}][product_id]`" @change="updateVariantOptions(item)" class="w-full appearance-none bg-transparent border border-outline-variant rounded-lg p-2 text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary" required>
                                            <option value="">Pilih produk...</option>
                                            <template x-for="product in products" :key="product.id">
                                                <option :value="product.id" x-text="product.name"></option>
                                            </template>
                                        </select>
                                    </td>
                                    <td class="p-4">
                                        <select x-model="item.variant_id" :name="`items[${index}][variant_id]`" @change="updatePrice(item)" class="w-full appearance-none bg-transparent border border-outline-variant rounded-lg p-2 text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary" required>
                                            <option value="">Pilih varian...</option>
                                            <template x-if="item.product_id">
                                                <template x-for="variant in products.find(p => p.id == item.product_id)?.variants || []" :key="variant.id">
                                                    <option :value="variant.id" x-text="variant.name"></option>
                                                </template>
                                            </template>
                                        </select>
                                    </td>
                                    <td class="p-4">
                                        <input x-model.number="item.quantity" :name="`items[${index}][quantity]`" @input="calculateTotal(item)" class="w-full bg-transparent border border-outline-variant rounded-lg p-2 text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary text-center" type="number" min="1" required/>
                                    </td>
                                    <td class="p-4">
                                        <input class="w-full bg-surface-dim/30 border border-transparent rounded-lg p-2 text-body-sm text-on-surface-variant cursor-not-allowed" disabled type="text" :value="formatRupiah(item.price)"/>
                                    </td>
                                    <td class="p-4 font-label-md text-primary" x-text="formatRupiah(item.total)">Rp 0</td>
                                    <td class="p-4 text-center">
                                        <button type="button" @click="if(items.length > 1) items.splice(index, 1)" class="text-error hover:text-error-container transition-colors remove-row" title="Hapus Baris">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <div class="p-md bg-surface-container-low/30 border-t border-surface-dim flex justify-between items-center">
                    <button type="button" @click="items.push({ id: Date.now(), product_id: '', variant_id: '', quantity: 1, price: 0, total: 0 })" class="flex items-center gap-xs text-primary font-label-md hover:bg-surface-dim px-4 py-2 rounded-lg transition-colors border border-outline-variant">
                        <span class="material-symbols-outlined text-sm">add</span>
                        Tambah Baris
                    </button>
                    <div class="text-right">
                        <span class="text-body-sm text-on-surface-variant mr-sm">Total Keseluruhan:</span>
                        <span class="font-headline-sm text-headline-sm text-primary" x-text="formatRupiah(grandTotal)">Rp 0</span>
                    </div>
                </div>
            </section>

            {{-- Footer Actions --}}
            <div class="flex flex-col sm:flex-row justify-end items-center gap-sm mt-xl mb-xl border-t border-outline-variant/30 pt-lg">
                <a href="{{ route('admin.dashboard') }}" class="w-full sm:w-auto px-8 py-3 rounded-lg font-label-md text-primary border border-primary hover:bg-surface-container-high transition-colors duration-200 text-center">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-lg font-label-md bg-on-primary-container text-white hover:bg-primary-container shadow-md transition-all duration-200 flex items-center justify-center gap-xs">
                    <span class="material-symbols-outlined text-sm">print</span>
                    Pratinjau & Cetak
                </button>
            </div>
        </form>
    </main>
</x-layout.admin>
