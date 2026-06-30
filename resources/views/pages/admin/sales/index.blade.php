<x-layout.admin title="Verifikasi Penjualan">
    <style>
        .shadow-level-1 {
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
        .shadow-level-2 {
            box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12);
        }
    </style>

    {{-- Page Header --}}
    <div class="flex justify-between items-end mb-lg">
        <div>
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Verifikasi Penjualan</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $sales->total() }} transaksi menunggu verifikasi</p>
        </div>
        <div class="flex gap-2">
            <button class="px-4 py-2 bg-surface border border-outline-variant rounded-full font-label-sm text-on-surface flex items-center gap-2 hover:bg-surface-variant transition-colors">
                <span class="material-symbols-outlined text-[16px]">filter_list</span>
                Filter
            </button>
        </div>
    </div>

    {{-- Transaction Table --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-surface-variant overflow-hidden mb-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container border-b border-outline-variant font-label-sm text-label-sm text-on-surface uppercase tracking-wider">
                        <th class="py-4 px-6 font-semibold">Tanggal</th>
                        <th class="py-4 px-6 font-semibold">Seller</th>
                        <th class="py-4 px-6 font-semibold">Produk</th>
                        <th class="py-4 px-6 font-semibold text-right">Qty</th>
                        <th class="py-4 px-6 font-semibold text-right">Total</th>
                        <th class="py-4 px-6 font-semibold text-center">Status</th>
                        <th class="py-4 px-6 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="font-body-sm text-body-sm">
                    @forelse ($sales as $sale)
                        <tr class="border-b border-surface-variant hover:bg-surface-container/50 transition-colors {{ $loop->odd ? '' : 'bg-[#faf5f2]' }}">
                            <td class="py-4 px-6 text-on-surface">
                                {{ $sale->created_at->format('d M Y') }}
                                <br/>
                                <span class="text-xs text-on-surface-variant">{{ $sale->created_at->format('H:i') }} WIB</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-surface-variant rounded flex items-center justify-center text-secondary overflow-hidden">
                                        @if ($sale->seller->photo)
                                            <img src="{{ Storage::url($sale->seller->photo) }}" alt="{{ $sale->seller->name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="material-symbols-outlined text-[20px]">storefront</span>
                                        @endif
                                    </div>
                                    <span class="font-medium text-primary">{{ $sale->seller->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex flex-col gap-1">
                                    @foreach($sale->details as $detail)
                                    <div class="flex items-center gap-3">
                                        <div class="w-6 h-6 bg-surface-variant rounded flex items-center justify-center text-secondary">
                                            <span class="material-symbols-outlined text-[12px]">coffee</span>
                                        </div>
                                        <span class="font-medium text-primary text-sm">{{ $detail->variant->product->name ?? '-' }} {{ $detail->variant->weight_grams ?? '' }}g &times; {{ $detail->quantity }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-4 px-6 text-right">{{ $sale->details->sum('quantity') }}</td>
                            <td class="py-4 px-6 text-right font-medium text-primary">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-center">
                                @php
                                    $statusColors = [
                                        'recorded' => 'bg-surface-container text-on-surface-variant border-outline',
                                        'verified' => 'bg-[#e6f4ea] text-[#137333] border-[#ceead6]',
                                        'rejected' => 'bg-error-container text-error border-error/20',
                                    ];
                                    $statusLabels = [
                                        'recorded' => 'Belum Verifikasi',
                                        'verified' => 'Sudah Verifikasi',
                                        'rejected' => 'Ditolak',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$sale->status->value] ?? 'bg-surface-container text-on-surface-variant border-outline' }} border">
                                    @if ($sale->status->value === 'verified')
                                        <span class="material-symbols-outlined text-[14px] mr-1">check_circle</span>
                                    @endif
                                    {{ $statusLabels[$sale->status->value] ?? ucfirst($sale->status->value) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if ($sale->status->value === 'recorded')
                                    <a href="{{ route('admin.sales.verify', $sale) }}" class="px-4 py-2 bg-accent hover:bg-accent/90 text-white rounded-lg font-label-sm transition-colors inline-flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[16px]">verified</span>
                                        Verifikasi
                                    </a>
                                @else
                                    <span class="text-on-surface-variant text-sm">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">inbox</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada transaksi untuk diverifikasi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-lg">
        {{ $sales->links() }}
    </div>
</x-layout.admin>
