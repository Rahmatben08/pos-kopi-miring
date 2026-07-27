<x-layout.seller title="Input Retur">
    <style>
        .ambient-shadow { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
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
                    <span class="text-primary font-medium">Input Retur</span>
                </div>
            </li>
        </ol>
    </nav>

    {{-- Page Header --}}
    <div class="mb-lg">
        <h2 class="font-headline-md text-headline-md text-on-surface mb-xs">Input Retur Barang</h2>
        <p class="text-body-md text-on-surface-variant">Ajukan pengembalian barang yang rusak atau tidak sesuai.</p>
    </div>

    {{-- Form Card --}}
    <div class="bg-surface-container-lowest rounded-xl ambient-shadow p-md md:p-lg max-w-[720px] mx-auto border border-outline-variant/30">
        <form action="{{ route('seller.returns.store') }}" method="POST" class="space-y-lg">
            @csrf

            {{-- Section 1: Pilih Produk --}}
            <section class="mb-lg">
                <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                    <span class="material-symbols-outlined text-secondary">inventory_2</span>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">1. Pilih Produk</h3>
                </div>
                <x-ui.select
                    name="variant_id"
                    label="Produk yang Diretur"
                    :options="$sellerStocks->map(fn($s) => ['value' => $s->variant_id, 'label' => ($s->variant->product->name ?? '-') . ' - ' . $s->variant->weight_grams . 'g (Stok: ' . $s->quantity . ')'])->toArray()"
                    placeholder="Pilih produk dari stok Anda..."
                    required
                />
            </section>

            {{-- Section 2: Detail Retur --}}
            <section class="mb-lg">
                <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                    <span class="material-symbols-outlined text-secondary">assignment</span>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface">2. Detail Retur</h3>
                </div>
                <div class="space-y-md">
                    <x-ui.input name="quantity" label="Jumlah Retur" type="number" placeholder="10" required />
                    <div class="flex flex-col gap-1">
                        <label class="font-label-md text-label-md text-on-surface mb-xs">Alasan Retur</label>
                        <textarea
                            name="reason"
                            rows="4"
                            class="w-full px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:border-accent focus:ring-1 focus:ring-accent/30 transition-colors font-body-sm text-body-sm"
                            placeholder="Jelaskan alasan retur secara detail..."
                            required
                        ></textarea>
                    </div>
                </div>
            </section>

            {{-- Info Box --}}
            <div class="bg-surface-container-low p-md rounded-lg border border-outline-variant/50 mb-lg">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-accent text-[20px] mt-0.5">info</span>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant mb-1">Perhatian</p>
                        <p class="font-body-sm text-body-sm text-on-surface">Retur akan diverifikasi oleh tim admin. Pastikan barang yang diretur dalam kondisi asli dan belum digunakan.</p>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-wrap justify-end gap-sm">
                <x-ui.button variant="ghost" :tag="'a'" :href="route('seller.dashboard')">Batal</x-ui.button>
                <x-ui.button variant="primary" type="submit">
                    <x-icon name="send" class="text-[18px]" />
                    Ajukan Retur
                </x-ui.button>
            </div>
        </form>
    </div>
</x-layout.seller>
