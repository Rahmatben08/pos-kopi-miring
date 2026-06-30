<x-layout.admin title="Laporan Keuangan">
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
    </style>

    <main class="flex-1 p-4 md:p-lg lg:p-margin-desktop max-w-container-max mx-auto w-full">
        {{-- Page Header --}}
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-end mb-xl gap-6">
            <div>
                <h1 class="font-headline-md text-headline-md text-primary mb-2">Laporan Keuangan</h1>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-xl">Pantau kesehatan finansial dan performa distribusi</p>
            </div>
            <form action="{{ route('admin.payments.index') }}" method="GET" class="print:hidden flex flex-col sm:flex-row gap-4 items-center bg-white p-2 rounded-2xl shadow-level-1">
                <div class="flex items-center px-4 py-2 border-r border-outline-variant/30">
                    <span class="material-symbols-outlined text-outline mr-2 text-sm">calendar_month</span>
                    <input type="date" name="date_from" value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}" class="bg-transparent border-none text-primary font-label-md text-label-md focus:ring-0 p-0 text-sm">
                    <span class="mx-2 text-outline-variant">-</span>
                    <input type="date" name="date_to" value="{{ request('date_to', now()->endOfMonth()->format('Y-m-d')) }}" class="bg-transparent border-none text-primary font-label-md text-label-md focus:ring-0 p-0 text-sm">
                </div>
                <button type="submit" class="bg-accent text-white px-6 py-2.5 rounded-xl font-label-md text-label-md shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all w-full sm:w-auto">
                    Generate Laporan
                </button>
            </form>
        </div>

        {{-- Actions Row --}}
        <div class="print:hidden flex justify-end gap-4 mb-8">
            <button onclick="window.print()" class="border border-primary text-primary px-4 py-2 rounded-xl font-label-md text-label-md hover:bg-primary hover:text-white transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">picture_as_pdf</span> Cetak PDF
            </button>
            <a href="{{ route('admin.payments.export', ['date_from' => request('date_from', now()->startOfMonth()->format('Y-m-d')), 'date_to' => request('date_to', now()->endOfMonth()->format('Y-m-d'))]) }}" class="bg-accent text-white px-4 py-2 rounded-xl font-label-md text-label-md shadow-sm hover:shadow-md transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">table_view</span> Export Excel
            </a>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-xl">
            {{-- Card 1: Total Pendapatan --}}
            <div class="bg-white rounded-[20px] p-6 shadow-level-1 hover:-translate-y-1 hover:shadow-level-2 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-surface-container rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex justify-between items-start mb-4 relative z-10">
                    <p class="font-body-sm text-body-sm text-on-surface-variant font-medium">Total Pendapatan Bulan Ini</p>
                    <div class="bg-[#F5ECD7] text-primary p-2 rounded-lg">
                        <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
                    </div>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-2 relative z-10">Rp {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}</h3>
                <div class="flex items-center gap-1 text-sm font-medium text-green-700 relative z-10">
                    <span class="material-symbols-outlined text-[16px]">trending_up</span>
                    <span>+{{ $stats['revenue_growth'] ?? 0 }}%</span>
                    <span class="text-outline text-xs font-normal ml-1">vs bulan lalu</span>
                </div>
            </div>

            {{-- Card 2: Total Tagihan --}}
            <div class="bg-white rounded-[20px] p-6 shadow-level-1 hover:-translate-y-1 hover:shadow-level-2 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-surface-container rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex justify-between items-start mb-4 relative z-10">
                    <p class="font-body-sm text-body-sm text-on-surface-variant font-medium">Total Tagihan Diterbitkan</p>
                    <div class="bg-[#F5ECD7] text-primary p-2 rounded-lg">
                        <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                    </div>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-2 relative z-10">Rp {{ number_format($stats['total_bills'] ?? 0, 0, ',', '.') }}</h3>
                <div class="flex items-center gap-1 text-sm text-on-surface-variant relative z-10">
                    <span class="bg-surface-variant px-2 py-0.5 rounded text-xs font-medium">{{ $stats['active_bills'] ?? 0 }} tagihan</span>
                    <span class="text-outline text-xs ml-1">aktif</span>
                </div>
            </div>

            {{-- Card 3: Tingkat Pelunasan --}}
            <div class="bg-white rounded-[20px] p-6 shadow-level-1 hover:-translate-y-1 hover:shadow-level-2 transition-all duration-300 flex flex-col justify-between items-start">
                <div class="w-full flex justify-between items-start mb-2">
                    <p class="font-body-sm text-body-sm text-on-surface-variant font-medium w-1/2">Tingkat Pelunasan</p>
                    <div class="relative w-16 h-16">
                        <svg class="w-16 h-16 transform -rotate-90">
                            <circle class="text-surface-variant" cx="32" cy="32" fill="transparent" r="28" stroke="currentColor" stroke-width="6"></circle>
                            <circle class="text-accent" cx="32" cy="32" fill="transparent" r="28" stroke="currentColor" stroke-dasharray="175" stroke-dashoffset="{{ 175 - (175 * ($stats['payment_rate'] ?? 85) / 100) }}" stroke-width="6"></circle>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="font-label-md text-primary">{{ $stats['payment_rate'] ?? 85 }}%</span>
                        </div>
                    </div>
                </div>
                <p class="text-xs text-outline mt-auto">Dari total nilai tagihan</p>
            </div>

            {{-- Card 4: Rata-rata Waktu Bayar --}}
            <div class="bg-white rounded-[20px] p-6 shadow-level-1 hover:-translate-y-1 hover:shadow-level-2 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-surface-container rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex justify-between items-start mb-4 relative z-10">
                    <p class="font-body-sm text-body-sm text-on-surface-variant font-medium">Rata-rata Waktu Bayar</p>
                    <div class="bg-[#F5ECD7] text-primary p-2 rounded-lg">
                        <span class="material-symbols-outlined text-[20px]">timer</span>
                    </div>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-2 relative z-10">{{ $stats['avg_payment_days'] ?? 5.3 }} hari</h3>
                <div class="inline-flex items-center px-2 py-1 rounded bg-green-100 text-green-800 text-xs font-semibold relative z-10">
                    Sangat Cepat
                </div>
            </div>
        </div>

        {{-- Bottom Section: Payment Status Table --}}
        <div class="bg-white rounded-[24px] shadow-level-1 overflow-hidden flex flex-col">
            <div class="p-6 border-b border-surface-variant flex justify-between items-center">
                <h2 class="font-headline-sm text-headline-sm text-primary">Status Pembayaran Seller</h2>
                <a href="{{ route('admin.payments.index') }}" class="text-sm font-medium text-accent hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-bright text-on-surface-variant font-label-md text-label-md border-b border-surface-variant">
                            <th class="py-4 px-6 font-semibold">Seller</th>
                            <th class="py-4 px-6 font-semibold">Tagihan</th>
                            <th class="py-4 px-6 font-semibold">Status</th>
                            <th class="py-4 px-6 font-semibold hidden sm:table-cell">Tanggal Lunas</th>
                            <th class="py-4 px-6 font-semibold hidden md:table-cell">Rekening Bank</th>
                            <th class="py-4 px-6 font-semibold hidden lg:table-cell">Bukti Transfer</th>
                            <th class="py-4 px-6 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse ($payments as $payment)
                            <tr class="border-b border-surface-variant/50 hover:bg-surface-container-low transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-secondary-container overflow-hidden flex items-center justify-center">
                                            <span class="material-symbols-outlined text-sm">storefront</span>
                                        </div>
                                        <span class="font-medium text-primary">{{ $payment->seller->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 font-medium">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                <td class="py-4 px-6">
                                    <x-ui.badge :variant="match($payment->status->value) {
                                        'paid' => 'success',
                                        'unpaid' => 'warning',
                                        'overdue' => 'error',
                                    }" size="sm">{{ $payment->status->value }}</x-ui.badge>
                                </td>
                                <td class="py-4 px-6 hidden sm:table-cell">
                                    {{ $payment->paid_at?->format('d M Y') ?? '-' }}
                                </td>
                                <td class="py-4 px-6 hidden md:table-cell text-on-surface-variant text-xs">
                                    @if($payment->bank_name)
                                        {{ $payment->bank_name }}<br>{{ $payment->account_number }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-4 px-6 hidden lg:table-cell">
                                    @if($payment->proof_path)
                                        <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank" class="text-accent hover:underline flex items-center gap-1 text-xs">
                                            <span class="material-symbols-outlined text-sm">image</span> Lihat
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    @if($payment->status->value !== 'paid' && $payment->proof_path)
                                        <form action="{{ route('admin.payments.approve', $payment) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded bg-success text-white text-xs hover:bg-green-700 transition-colors shadow-sm flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[14px]">verified</span> Verifikasi
                                            </button>
                                        </form>
                                    @elseif($payment->status->value === 'paid')
                                        <span class="text-success text-xs font-medium"><span class="material-symbols-outlined text-[14px] align-middle mr-1">check_circle</span>Lunas</span>
                                    @else
                                        <span class="text-outline text-xs italic">Menunggu Bukti</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-on-surface-variant">
                                    Tidak ada tagihan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-md">
            {{ $payments->links() }}
        </div>
    </main>
</x-layout.admin>
