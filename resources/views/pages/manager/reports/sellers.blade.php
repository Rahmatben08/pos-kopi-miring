<x-layout.manager title="Performa Seller">
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
    </style>

    {{-- Page Header --}}
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-end mb-xl gap-6">
        <div>
            <h1 class="font-headline-md text-headline-md text-primary mb-2">Performa Seller</h1>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-xl">Peringkat dan kontribusi penjualan tiap mitra/seller</p>
        </div>
        <form action="{{ route('manager.reports.sellers') }}" method="GET" class="flex flex-col sm:flex-row gap-4 items-center bg-white p-2 rounded-2xl shadow-[0px_4px_20px_rgba(61,28,2,0.06)] border border-outline-variant/30">
            <div class="flex items-center px-4 py-2">
                <span class="material-symbols-outlined text-outline mr-2 text-sm">calendar_month</span>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="bg-transparent border-none text-primary font-label-md text-label-md focus:ring-0 p-0 cursor-pointer" />
            </div>
            <div class="flex items-center px-4 py-2 border-l border-outline-variant/30">
                <span class="material-symbols-outlined text-outline mr-2 text-sm">event</span>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="bg-transparent border-none text-primary font-label-md text-label-md focus:ring-0 p-0 cursor-pointer" />
            </div>
            <button type="submit" class="bg-brand-accent hover:bg-brand-accent/90 text-white px-6 py-2 rounded-xl font-label-md transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">search</span>
                Tampilkan
            </button>
        </form>
    </div>

    {{-- Sellers Table --}}
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
            <div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-1">Daftar Peringkat Seller</h3>
                <p class="text-sm text-on-surface-variant">Diurutkan berdasarkan total nilai penjualan tertinggi</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low/50">
                    <tr>
                        <th class="px-lg py-4 font-label-sm text-label-sm text-on-surface-variant w-16 text-center">Rank</th>
                        <th class="px-lg py-4 font-label-sm text-label-sm text-on-surface-variant">Seller Info</th>
                        <th class="px-lg py-4 font-label-sm text-label-sm text-on-surface-variant text-right">Items Terjual</th>
                        <th class="px-lg py-4 font-label-sm text-label-sm text-on-surface-variant text-right">Total Nilai Penjualan</th>
                        <th class="px-lg py-4 font-label-sm text-label-sm text-on-surface-variant text-right">Target (Bulan ini)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @php $rank = 1; @endphp
                    @forelse ($sellers as $seller)
                        <tr class="hover:bg-surface-bright/50 transition-colors">
                            <td class="px-lg py-4 text-center">
                                @if($rank == 1)
                                    <span class="inline-flex w-8 h-8 rounded-full bg-brand-gold/20 text-brand-gold items-center justify-center font-bold">1</span>
                                @elseif($rank == 2)
                                    <span class="inline-flex w-8 h-8 rounded-full bg-surface-variant text-on-surface-variant items-center justify-center font-bold">2</span>
                                @elseif($rank == 3)
                                    <span class="inline-flex w-8 h-8 rounded-full bg-[#cd7f32]/20 text-[#cd7f32] items-center justify-center font-bold">3</span>
                                @else
                                    <span class="font-label-md text-label-md text-on-surface-variant">{{ $rank }}</span>
                                @endif
                            </td>
                            <td class="px-lg py-4">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($seller->store->name ?? $seller->name) }}&background=F7F3ED&color=C8892A" class="w-10 h-10 rounded-full border border-outline-variant/50">
                                    <div>
                                        <p class="font-label-md text-label-md text-primary">{{ $seller->store->name ?? 'Toko ' . $seller->name }}</p>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $seller->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-lg py-4 text-right">
                                <span class="font-label-md text-label-md text-primary">{{ $seller->total_items_sold }} <span class="text-xs font-normal">pcs</span></span>
                            </td>
                            <td class="px-lg py-4 text-right">
                                <span class="font-headline-sm text-brand-dark">Rp {{ number_format($seller->total_sales_amount, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-lg py-4 text-right">
                                @php
                                    $target = $seller->sellerProfile->target_sales_monthly ?? 0;
                                    $percentage = $target > 0 ? min(100, round(($seller->total_items_sold / $target) * 100)) : 0;
                                @endphp
                                @if($target > 0)
                                    <div class="flex flex-col items-end gap-1">
                                        <span class="text-xs font-medium text-on-surface-variant">{{ $seller->total_items_sold }} / {{ $target }}</span>
                                        <div class="w-24 h-1.5 bg-surface-container rounded-full overflow-hidden">
                                            <div class="h-full {{ $percentage >= 100 ? 'bg-success' : 'bg-brand-accent' }} rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-xs text-on-surface-variant">-</span>
                                @endif
                            </td>
                        </tr>
                        @php $rank++; @endphp
                    @empty
                        <tr>
                            <td colspan="5" class="px-lg py-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">group_off</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada data seller untuk ditampilkan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout.manager>
