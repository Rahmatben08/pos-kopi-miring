<x-layout.seller title="Riwayat Penjualan">
    <style>
        .shadow-level-1 { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .shadow-level-2 { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
    </style>

    {{-- Filter Section --}}
    <section class="bg-surface-container-lowest p-4 rounded-xl shadow-level-1 border border-outline-variant/30 mb-lg">
        <form action="{{ route('seller.sales.history') }}" method="GET">
            <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                <div class="flex flex-wrap items-center gap-4 w-full md:w-auto">
                    <div class="flex items-center border border-outline-variant rounded-md overflow-hidden bg-surface-container-lowest focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                        <div class="pl-3 py-2 text-on-surface-variant bg-surface-container">
                            <span class="material-symbols-outlined text-[18px]">calendar_month</span>
                        </div>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="border-0 focus:ring-0 text-body-sm font-body-sm py-2 px-3 text-on-surface bg-transparent">
                        <span class="text-on-surface-variant px-2">-</span>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="border-0 focus:ring-0 text-body-sm font-body-sm py-2 px-3 text-on-surface bg-transparent">
                    </div>
                </div>
                <button type="submit" class="w-full md:w-auto flex items-center justify-center gap-2 bg-primary text-white px-4 py-2 rounded-md font-label-sm text-label-sm hover:bg-primary-container transition-colors whitespace-nowrap shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">filter_list</span>
                    Filter
                </button>
            </div>
        </form>
    </section>

    {{-- Summary Cards --}}
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-lg">
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-level-1 border border-outline-variant/30 flex flex-col gap-2 hover:shadow-level-2 transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-surface-container rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider relative z-10">Total Transaksi</p>
            <h3 class="font-headline-md text-headline-md text-primary relative z-10 mt-2">{{ $sales->total() }}</h3>
        </div>
        <div class="bg-primary p-6 rounded-xl shadow-level-1 flex flex-col gap-2 hover:shadow-level-2 transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary-container rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
            <p class="font-label-sm text-label-sm text-secondary-container uppercase tracking-wider relative z-10">Total Penjualan</p>
            <h3 class="font-headline-md text-headline-md text-accent relative z-10 mt-2">Rp {{ number_format($sales->sum('total_price'), 0, ',', '.') }}</h3>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-xl shadow-level-1 border border-outline-variant/30 flex flex-col gap-2 hover:shadow-level-2 transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-surface-container rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider relative z-10">Rata-rata per Transaksi</p>
            <h3 class="font-headline-md text-headline-md text-primary relative z-10 mt-2">Rp {{ $sales->count() > 0 ? number_format($sales->sum('total_price') / $sales->count(), 0, ',', '.') : 0 }}</h3>
        </div>
    </section>

    {{-- Transaction Table --}}
    <section class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 overflow-hidden mb-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-surface-container border-b border-outline-variant font-label-sm text-label-sm text-on-surface uppercase tracking-wider">
                        <th class="py-4 px-6 font-semibold">Tanggal</th>
                        <th class="py-4 px-6 font-semibold">Produk</th>
                        <th class="py-4 px-6 font-semibold text-right">Qty</th>
                        <th class="py-4 px-6 font-semibold text-right">Total</th>
                        <th class="py-4 px-6 font-semibold text-center">Status</th>
                        <th class="py-4 px-6 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="font-body-sm text-body-sm divide-y divide-outline-variant/30">
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-surface-container/50 transition-colors">
                            <td class="py-4 px-6 text-on-surface">
                                {{ $sale->sale_date->format('d M Y') }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex flex-col gap-2">
                                    @foreach($sale->details as $detail)
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-surface-variant rounded flex items-center justify-center text-secondary">
                                            <span class="material-symbols-outlined text-[16px]">coffee</span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-primary text-sm">{{ $detail->variant->product->name ?? '-' }}</span>
                                            <p class="text-xs text-on-surface-variant">{{ $detail->variant->weight_grams }}g &times; {{ $detail->quantity }}</p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-4 px-6 text-right font-medium text-on-surface">
                                {{ $sale->details->sum('quantity') }}
                            </td>
                            <td class="py-4 px-6 text-right font-medium text-primary">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-center">
                                @if($sale->status->value === 'paid')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#e6f4ea] text-[#137333] border border-[#ceead6]">
                                        <span class="material-symbols-outlined text-[14px] mr-1">check_circle</span>
                                        Sudah Disetor
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-surface-container border border-outline text-on-surface-variant">
                                        Belum Disetor
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <a href="{{ route('seller.sales.print', $sale) }}" target="_blank"
                                   class="inline-flex items-center gap-1 text-xs px-3 py-1.5 rounded-lg border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-[14px]">receipt</span>
                                    Struk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">receipt_long</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat penjualan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sales->hasPages())
            <div class="px-6 py-4 flex flex-col sm:flex-row items-center justify-between border-t border-outline-variant/30 bg-surface-container-lowest gap-sm">
                <div class="font-body-sm text-body-sm text-on-surface-variant text-center sm:text-left">
                    Menampilkan {{ $sales->firstItem() }}-{{ $sales->lastItem() }} dari {{ $sales->total() }} transaksi
                </div>
                <div class="flex items-center gap-1">
                    {{ $sales->links() }}
                </div>
            </div>
        @endif
    </section>
</x-layout.seller>
