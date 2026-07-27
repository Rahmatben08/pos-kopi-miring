<x-layout.admin title="Preview Surat Order">
    <style>
        .a4-paper {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 0 auto;
            background: white;
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
            border-radius: 0;
        }
        @media print {
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            body { background: white !important; margin: 0; padding: 0; font-size: 11pt; }
            header, aside, nav, .no-print { display: none !important; }
            main { padding: 0 !important; overflow: visible !important; }
            .a4-paper {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 15mm !important;
                width: 100% !important;
                min-height: auto !important;
                page-break-after: avoid;
            }
            table { border-collapse: collapse !important; }
            thead { display: table-header-group; }
            tr { page-break-inside: avoid; }
        }
    </style>

    <main class="flex-grow flex flex-col w-full">
        {{-- Action Bar (Top of Page) --}}
        <div class="no-print sticky top-0 z-40 bg-surface-container-low border-b border-outline-variant px-4 md:px-margin-desktop py-md flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
            <div>
                <h1 class="font-headline-sm text-headline-sm text-primary">Preview Surat Order</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $order->order_number }}</p>
            </div>
            <div class="flex flex-wrap gap-3 items-center">
                @if($order->status === 'pending')
                    <form action="{{ route('admin.orders.approve', $order) }}" method="POST" class="m-0 w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto px-6 py-2 rounded-DEFAULT bg-success text-white font-label-md text-label-md hover:bg-green-700 transition-colors flex items-center justify-center gap-2 shadow-md">
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            Approve & Proses Stok
                        </button>
                    </form>
                @else
                    <span class="px-4 py-1.5 rounded-full bg-surface-variant text-on-surface-variant font-label-sm border border-outline-variant/30">
                        Status: {{ ucfirst($order->status) }}
                    </span>
                @endif
                <button onclick="window.print()" class="w-full sm:w-auto px-6 py-2 rounded-DEFAULT bg-accent text-white font-label-md text-label-md hover:bg-yellow-600 transition-colors flex items-center justify-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">print</span>
                    Cetak Surat Jalan
                </button>
            </div>
        </div>

        {{-- Document Container --}}
        <div class="p-lg flex-grow overflow-auto bg-surface flex justify-center">
            {{-- A4 Document Wrapper --}}
            <div class="a4-paper flex flex-col text-on-surface bg-white relative">
                {{-- Watermark / Background Texture (Subtle) --}}
                <div class="absolute inset-0 opacity-5 pointer-events-none flex items-center justify-center overflow-hidden">
                    <span class="material-symbols-outlined text-[400px] text-primary">coffee_maker</span>
                </div>

                {{-- Document Header --}}
                <header class="text-center mb-xl border-b-2 border-primary-container pb-md relative z-10">
                    <div class="flex justify-center mb-sm">
                        <span class="material-symbols-outlined text-[48px] text-primary-container">local_cafe</span>
                    </div>
                    <h2 class="font-headline-md text-headline-md text-primary-container tracking-wider uppercase mb-xs">Kopi Miring</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant italic mb-lg">Artisan Roastery & Distribution</p>
                    <h1 class="font-display-lg text-display-lg text-primary uppercase mt-sm">Surat Order</h1>
                </header>

                {{-- Document Metadata & Parties --}}
                <div class="flex justify-between mb-xl font-body-md relative z-10">
                    {{-- Left: From / Meta --}}
                    <div class="w-1/2 pr-md">
                        <div class="mb-sm">
                            <span class="font-bold text-primary mr-2">NO. SO:</span>
                            <span>SO-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="mb-md">
                            <span class="font-bold text-primary mr-2">Tanggal:</span>
                            <span>{{ $order->sale_date->format('d F Y') }}</span>
                        </div>
                        <div class="mt-md">
                            <h3 class="font-bold text-primary-container mb-xs border-b border-outline-variant inline-block pb-1">DARI (FROM):</h3>
                            <p class="font-semibold mt-xs">Admin Kopi Miring</p>
                            <p class="text-on-surface-variant text-sm mt-1">Gudang Pusat Kopi Miring<br/>Jl. Kopi Raya No. 1, Jakarta Selatan</p>
                        </div>
                    </div>
                    {{-- Right: To --}}
                    <div class="w-1/2 pl-md text-right border-l border-outline-variant">
                        <h3 class="font-bold text-primary-container mb-xs border-b border-outline-variant inline-block pb-1">KEPADA (TO):</h3>
                        <p class="font-semibold mt-xs text-lg">{{ $order->seller->name ?? 'Seller' }}</p>
                        <p class="text-on-surface-variant mt-1">
                            @if($order->shipping_address)
                                {{ $order->shipping_address }}
                            @else
                                Alamat seller sesuai data terdaftar
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Product Table --}}
                <div class="mb-xl relative z-10">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-y border-primary-container text-primary-container">
                                <th class="py-sm px-sm font-label-md text-label-md w-12 text-center">No</th>
                                <th class="py-sm px-sm font-label-md text-label-md">Nama Produk</th>
                                <th class="py-sm px-sm font-label-md text-label-md">Varian</th>
                                <th class="py-sm px-sm font-label-md text-label-md text-center">Jumlah</th>
                                <th class="py-sm px-sm font-label-md text-label-md text-right">Harga Satuan</th>
                                <th class="py-sm px-sm font-label-md text-label-md text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="font-body-sm">
                            @foreach($order->items as $index => $item)
                            <tr class="border-b border-outline-variant/30 hover:bg-surface-container-lowest transition-colors">
                                <td class="py-sm px-sm text-center text-on-surface-variant">{{ $index + 1 }}</td>
                                <td class="py-sm px-sm font-medium text-primary">{{ $item->variant->product->name ?? 'Produk' }}</td>
                                <td class="py-sm px-sm">
                                    <span class="inline-block bg-[#F5ECD7] text-primary px-2 py-0.5 rounded-full text-xs">{{ $item->variant->weight_grams }}g</span>
                                </td>
                                <td class="py-sm px-sm text-center">{{ $item->quantity }} pcs</td>
                                <td class="py-sm px-sm text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="py-sm px-sm text-right font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Totals Section --}}
                <div class="flex justify-end mb-xl relative z-10">
                    <div class="w-1/3 bg-surface-container-low p-md rounded-DEFAULT border border-outline-variant/50">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-primary">Subtotal:</span>
                            <span class="font-headline-sm text-headline-sm text-primary-container">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Notes --}}
                @if($order->notes)
                    <div class="mb-xl relative z-10">
                        <p class="font-label-sm text-label-sm text-on-surface-variant mb-1">Catatan:</p>
                        <p class="font-body-sm text-body-sm">{{ $order->notes }}</p>
                    </div>
                @endif

                {{-- Signatures --}}
                <div class="flex justify-end mb-xl relative z-10 mt-auto pt-xl">
                    <div class="text-center w-64">
                        <p class="font-body-sm text-on-surface-variant mb-xl">Disetujui Oleh,</p>
                        <div class="border-b border-primary-container mb-xs w-full"></div>
                        <p class="font-bold text-primary">Admin Kopi Miring</p>
                        <p class="font-label-sm text-label-sm text-on-surface-variant mt-1">Authorized Signature</p>
                    </div>
                </div>

                {{-- Footer --}}
                <footer class="mt-auto pt-md border-t border-outline-variant text-center relative z-10">
                    <p class="font-body-sm text-body-sm text-on-surface-variant italic">
                        Dokumen ini sah secara digital dan merupakan bukti pengiriman resmi Kopi Miring.
                    </p>
                </footer>
            </div>
        </div>
    </main>
</x-layout.admin>
