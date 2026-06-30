<x-layout.seller title="Evaluasi Kinerja">
<style>
.shadow-level-1 { box-shadow: 0px 4px 20px rgba(61,28,2,0.06); }
.shadow-level-2 { box-shadow: 0px 8px 30px rgba(61,28,2,0.12); }
</style>

{{-- Page Header --}}
<div class="mb-lg">
    <h2 class="font-headline-md text-headline-md text-primary mb-1">Evaluasi Kinerja Toko</h2>
    <p class="font-body-sm text-on-surface-variant">Tinjauan komprehensif performa penjualan Anda (12 bulan terakhir)</p>
</div>

{{-- Row 1: Skor Kinerja + KPI Utama --}}
<div class="grid grid-cols-1 lg:grid-cols-4 gap-md mb-lg">

    {{-- Performance Score Card --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 p-6 flex flex-col items-center justify-center border border-outline-variant/30 lg:col-span-1">
        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-4">Skor Kinerja</p>
        <div class="relative w-32 h-32 mb-3">
            <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="45" fill="none" stroke="#f0e8d8" stroke-width="10"/>
                @php
                    $strokeColor = $performanceScore >= 75 ? '#2e7d32' : ($performanceScore >= 50 ? '#b06000' : '#c62828');
                    $offset = 282.74 - ($performanceScore / 100) * 282.74;
                @endphp
                <circle cx="50" cy="50" r="45" fill="none"
                    stroke="{{ $strokeColor }}"
                    stroke-width="10" stroke-linecap="round"
                    style="stroke-dasharray: 282.74; stroke-dashoffset: {{ $offset }};"
                />
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="font-headline-md text-headline-md text-primary">{{ $performanceScore }}</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">/100</span>
            </div>
        </div>
        @php
            if ($performanceScore >= 75) {
                $gradeLabel = "Sangat Baik";
                $gradeClass = "text-[#137333] bg-[#e6f4ea]";
            } elseif ($performanceScore >= 50) {
                $gradeLabel = "Cukup Baik";
                $gradeClass = "text-[#b06000] bg-[#FEF7E0]";
            } else {
                $gradeLabel = "Perlu Ditingkatkan";
                $gradeClass = "text-error bg-error-container";
            }
        @endphp
        <span class="px-3 py-1 rounded-full font-label-sm text-label-sm {{ $gradeClass }}">{{ $gradeLabel }}</span>
    </div>

    {{-- KPI Cards --}}
    <div class="lg:col-span-3 grid grid-cols-1 sm:grid-cols-3 gap-md">
        {{-- Pendapatan --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 p-5 border border-outline-variant/30">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-accent/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-accent text-[20px]" style="font-variation-settings: 'FILL' 1">payments</span>
                </div>
                @php
                    $growthBg = $revenueGrowth >= 0 ? 'bg-[#e6f4ea] text-[#137333]' : 'bg-error-container text-error';
                    $growthSign = $revenueGrowth >= 0 ? '+' : '';
                @endphp
                <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $growthBg }}">
                    {{ $growthSign }}{{ $revenueGrowth }}%
                </span>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-1">Pendapatan Bulan Ini</p>
            <p class="font-headline-sm text-headline-sm text-primary">Rp {{ number_format($currentMonthRevenue, 0, ',', '.') }}</p>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 text-xs">vs Rp {{ number_format($lastMonthRevenue, 0, ',', '.') }} bulan lalu</p>
        </div>

        {{-- Transaksi --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 p-5 border border-outline-variant/30">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-[20px]" style="font-variation-settings: 'FILL' 1">receipt_long</span>
                </div>
                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant border">{{ $verifiedRatio }}% verified</span>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-1">Total Transaksi</p>
            <p class="font-headline-sm text-headline-sm text-primary">{{ $totalTransactions }}</p>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 text-xs">{{ $verifiedTransactions }} telah diverifikasi</p>
        </div>

        {{-- Bulan Terbaik & Retur --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 p-5 border border-outline-variant/30">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-[#FEF7E0] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[#b06000] text-[20px]" style="font-variation-settings: 'FILL' 1">star</span>
                </div>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-1">Bulan Terbaik</p>
            <p class="font-headline-sm text-headline-sm text-primary">
                @if($bestMonth && $bestMonth->total > 0)
                    {{ $bestMonth->month_name }} '{{ substr($bestMonth->year, 2) }}
                @else
                    -
                @endif
            </p>
            <p class="font-body-sm text-body-sm text-error mt-1 text-xs">{{ $totalReturns }} retur bulan ini</p>
        </div>
    </div>
</div>

{{-- Row 2: Bar Chart 12 Bulan + Top Produk --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-md">

    {{-- Bar Chart 12 Bulan --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 p-6 border border-outline-variant/30 lg:col-span-2">
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1">trending_up</span>
                Tren Pendapatan (12 Bulan)
            </h3>
        </div>
        @php $maxTotal = $monthlySales->max('total') ?: 1; @endphp
        <div class="flex items-end gap-1.5" style="height: 160px; align-items: flex-end;">
            @foreach ($monthlySales as $month)
            @php
                $pct = $maxTotal > 0 ? ($month->total / $maxTotal) * 100 : 0;
                $barH = max(4, round($pct * 1.4));
                $isCurrent = $month->month == now()->month && $month->year == now()->year;
            @endphp
            <div class="flex-1 flex flex-col items-center justify-end gap-1 group relative" style="height: 160px;">
                {{-- Tooltip --}}
                <div class="absolute bottom-full mb-1 left-1/2 -translate-x-1/2 hidden group-hover:block z-10 pointer-events-none">
                    <div class="bg-on-surface text-surface text-[10px] font-medium px-2 py-1 rounded whitespace-nowrap shadow-level-1">
                        Rp {{ number_format($month->total, 0, ',', '.') }}
                    </div>
                </div>
                <div
                    class="w-full rounded-t-sm transition-all duration-300 {{ $isCurrent ? 'bg-accent' : 'bg-accent/40 group-hover:bg-accent/70' }}"
                    style="height: {{ $barH }}px"
                ></div>
                <span class="font-body-sm text-[9px] text-on-surface-variant leading-tight text-center">{{ $month->month_name }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Top 5 Produk --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 p-6 border border-outline-variant/30">
        <h3 class="font-headline-sm text-headline-sm text-primary mb-5 flex items-center gap-2">
            <span class="material-symbols-outlined text-[#b06000] text-[20px]" style="font-variation-settings: 'FILL' 1">emoji_events</span>
            Top Produk Terlaris
        </h3>
        <div class="space-y-4">
            @forelse ($topProducts as $i => $prod)
            @php $maxQty = $topProducts->max('total_qty') ?: 1; @endphp
            <div>
                <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="text-[11px] font-bold w-4 text-on-surface-variant shrink-0">{{ $i + 1 }}</span>
                        <span class="font-label-sm text-label-sm text-on-surface truncate">
                            {{ $prod->variant->product->name ?? '-' }} {{ $prod->variant->weight_grams }}g
                        </span>
                    </div>
                    <span class="font-label-sm text-label-sm text-primary shrink-0 ml-2">{{ $prod->total_qty }} pcs</span>
                </div>
                <div class="h-1.5 bg-surface-container rounded-full ml-6">
                    <div class="h-full bg-accent rounded-full transition-all duration-500" style="width: {{ ($prod->total_qty / $maxQty) * 100 }}%"></div>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <span class="material-symbols-outlined text-outline text-4xl mb-2 block">bar_chart</span>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada data penjualan.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

</x-layout.seller>
