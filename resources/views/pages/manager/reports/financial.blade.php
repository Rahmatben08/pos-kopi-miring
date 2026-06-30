<x-layout.manager title="Laporan Keuangan">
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
            <h1 class="font-headline-md text-headline-md text-primary mb-2">Laporan Keuangan</h1>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-xl">Pantau kesehatan finansial dan performa distribusi</p>
        </div>
        <form action="{{ route('manager.reports.financial') }}" method="GET" class="flex flex-col sm:flex-row gap-4 items-center bg-white p-2 rounded-2xl shadow-[0px_4px_20px_rgba(61,28,2,0.06)] border border-outline-variant/30">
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

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-lg mb-xl">
        {{-- Total Penjualan --}}
        <div class="glass-card rounded-2xl p-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-brand-accent/5 rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="material-symbols-outlined text-brand-accent text-3xl">payments</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Total Penjualan</p>
                <p class="font-headline-md text-headline-md text-primary">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                <div class="mt-4 pt-4 border-t border-outline-variant/30">
                    <p class="text-xs text-on-surface-variant">Periode {{ \Carbon\Carbon::parse($dateFrom)->format('d M') }} - {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}</p>
                </div>
            </div>
        </div>

        {{-- Total Pembayaran Masuk --}}
        <div class="glass-card rounded-2xl p-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-success/5 rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="material-symbols-outlined text-success text-3xl">account_balance_wallet</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Total Pembayaran Masuk</p>
                <p class="font-headline-md text-headline-md text-success">Rp {{ number_format($totalPayments, 0, ',', '.') }}</p>
                <div class="mt-4 pt-4 border-t border-outline-variant/30">
                    @php
                        $collectionRate = $totalSales > 0 ? round(($totalPayments / $totalSales) * 100, 1) : 0;
                    @endphp
                    <p class="text-xs text-on-surface-variant">{{ $collectionRate }}% dari total tagihan</p>
                </div>
            </div>
        </div>

        {{-- Rata-rata per Hari --}}
        <div class="glass-card rounded-2xl p-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-brand-dark/5 rounded-full -mr-16 -mt-16"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <span class="material-symbols-outlined text-brand-dark text-3xl">trending_up</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Rata-rata Penjualan Harian</p>
                <p class="font-headline-md text-headline-md text-brand-dark">Rp {{ number_format($salesByDay->avg('total'), 0, ',', '.') }}</p>
                <div class="mt-4 pt-4 border-t border-outline-variant/30">
                    <p class="text-xs text-on-surface-variant">{{ $salesByDay->count() }} hari transaksi</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Daily Sales Table --}}
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center">
            <div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-1">Penjualan per Hari</h3>
                <p class="text-sm text-on-surface-variant">Detail transaksi harian dalam periode terpilih</p>
            </div>
            <button class="text-brand-accent hover:bg-brand-accent/5 px-4 py-2 rounded-lg font-label-sm transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">download</span>
                Export CSV
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low/50">
                    <tr>
                        <th class="px-lg py-4 font-label-sm text-label-sm text-on-surface-variant">Tanggal</th>
                        <th class="px-lg py-4 font-label-sm text-label-sm text-on-surface-variant text-right">Total Penjualan</th>
                        <th class="px-lg py-4 font-label-sm text-label-sm text-on-surface-variant text-right">Persentase</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($salesByDay as $day)
                        @php
                            $maxTotal = $salesByDay->max('total');
                            $percentage = $maxTotal > 0 ? round(($day->total / $maxTotal) * 100, 1) : 0;
                        @endphp
                        <tr class="hover:bg-surface-bright/50 transition-colors">
                            <td class="px-lg py-4">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-outline text-sm">calendar_today</span>
                                    <span class="font-body-sm text-body-sm text-primary">{{ \Carbon\Carbon::parse($day->sale_date)->format('d M Y') }}</span>
                                </div>
                            </td>
                            <td class="px-lg py-4 text-right">
                                <span class="font-label-md text-label-md text-primary">Rp {{ number_format($day->total, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-lg py-4">
                                <div class="flex items-center gap-3 justify-end">
                                    <div class="w-32 h-2 bg-surface-container rounded-full overflow-hidden">
                                        <div class="h-full bg-brand-accent rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="text-xs font-label-sm text-on-surface-variant w-12 text-right">{{ $percentage }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-lg py-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">inbox</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada data penjualan untuk periode ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout.manager>
