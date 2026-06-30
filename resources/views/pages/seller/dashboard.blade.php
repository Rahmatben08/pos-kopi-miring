<x-layout.seller title="Dashboard">
    <main class="flex-1 md:ml-64 pt-20 md:pt-10 px-margin-mobile md:px-margin-desktop pb-20 min-h-screen">
        {{-- TOP GREETING BAR --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-lg gap-6">
            <div>
                <h1 class="font-headline-md text-[28px] text-primary mb-1">Halo, {{ auth()->user()->store->name ?? 'Toko' }} 👋</h1>
                <p class="font-body-sm text-on-surface-variant">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="flex gap-4 w-full md:w-auto">
                <a href="{{ route('seller.payments.index') }}" class="flex-1 md:flex-none border-2 border-primary text-primary font-label-md px-6 py-3 rounded-lg hover:bg-primary/5 transition-colors text-center">
                    Setor Pembayaran
                </a>
                <a href="{{ route('seller.sales.create') }}" class="flex-1 md:flex-none bg-accent text-on-primary font-label-md px-6 py-3 rounded-lg shadow-sm hover:bg-accent/90 transition-colors text-center">
                    Input Penjualan
                </a>
            </div>
        </div>

        {{-- STAT CARDS ROW --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-md mb-xl">
            {{-- Card 1: Stok Etalase Aktif --}}
            <div class="glass-card p-md flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="font-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Stok Etalase Aktif</p>
                        <h3 class="font-headline-md text-[36px] text-primary leading-none">{{ $stats['active_stock'] ?? 0 }} <span class="text-body-lg">pcs</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-warning/10 flex items-center justify-center text-warning">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">shopping_bag</span>
                    </div>
                </div>
                <p class="font-body-sm text-on-surface-variant flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px] text-error">arrow_downward</span>
                    {{ $stats['sold_today'] ?? 0 }} terjual hari ini
                </p>
            </div>

            {{-- Card 2: Belum Disetor --}}
            <div class="glass-card p-md flex flex-col justify-between border-t-4 border-t-error">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="font-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Belum Disetor</p>
                        <h3 class="font-headline-md text-[24px] md:text-[28px] text-accent leading-none mb-2">Rp {{ number_format($stats['unsettled_amount'] ?? 0, 0, ',', '.') }}</h3>
                        @if(($stats['unsettled_amount'] ?? 0) > 0)
                            <span class="inline-block bg-error text-on-error font-label-sm px-2 py-1 rounded-sm text-[10px]">BELUM LUNAS</span>
                        @endif
                    </div>
                    <div class="w-12 h-12 rounded-full bg-error/10 flex items-center justify-center text-error">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">account_balance_wallet</span>
                    </div>
                </div>
                <div class="h-4"></div>
            </div>

            {{-- Card 3: Penjualan Bulan Ini --}}
            <div class="glass-card p-md flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="font-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Penjualan Bulan {{ now()->translatedFormat('F') }}</p>
                        <h3 class="font-headline-md text-[36px] text-primary leading-none">{{ $stats['monthly_sales'] ?? 0 }} <span class="text-body-lg">pcs</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-success/10 flex items-center justify-center text-success">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">monitoring</span>
                    </div>
                </div>
                <p class="font-body-sm text-success flex items-center gap-1 font-medium">
                    <span class="material-symbols-outlined text-[16px]">arrow_upward</span>
                    {{ $stats['monthly_growth'] ?? 0 }}% dari bulan lalu
                </p>
            </div>

            {{-- Card 4: Barang Retur --}}
            <div class="glass-card p-md flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="font-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Barang Retur</p>
                        <h3 class="font-headline-md text-[36px] text-primary leading-none">{{ $stats['pending_returns'] ?? 0 }} <span class="text-body-lg">pcs</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-warning/10 flex items-center justify-center text-warning">
                        <span class="material-symbols-outlined">refresh</span>
                    </div>
                </div>
                <p class="font-body-sm text-warning flex items-center gap-1 font-medium">
                    <span class="material-symbols-outlined text-[16px]">sync</span>
                    {{ $stats['processing_returns'] ?? 0 }} sedang diproses
                </p>
            </div>
        </div>

        {{-- MAIN CONTENT SECTION --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-md">
            {{-- LEFT COLUMN (2/3 width) --}}
            <div class="lg:col-span-2 space-y-md">
                {{-- STOK SNAPSHOT --}}
                <div class="glass-card p-md">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-headline-sm text-primary">Stok Snapshot</h2>
                        <a href="{{ route('seller.stock.index') }}" class="text-secondary font-label-md hover:text-primary transition-colors flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px]">filter_list</span> Filter
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left font-body-sm">
                            <thead>
                                <tr class="text-on-surface-variant border-b border-outline-variant/30">
                                    <th class="pb-3 font-medium">Nama Produk</th>
                                    <th class="pb-3 font-medium text-right">Stok Masuk</th>
                                    <th class="pb-3 font-medium text-right">Terjual</th>
                                    <th class="pb-3 font-medium text-right">Sisa</th>
                                    <th class="pb-3 font-medium text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/20">
                                @forelse ($stockItems as $item)
                                    <tr class="hover:bg-surface-variant/30 transition-colors">
                                        <td class="py-4 font-medium text-primary">{{ $item->variant->product->name ?? 'Produk' }}</td>
                                        <td class="py-4 text-right">{{ $item->stock_in }}</td>
                                        <td class="py-4 text-right">{{ $item->sold }}</td>
                                        <td class="py-4 text-right font-semibold {{ $item->remaining <= 0 ? 'text-error' : ($item->remaining <= 5 ? 'text-warning' : '') }}">{{ $item->remaining }}</td>
                                        <td class="py-4 text-center">
                                            @if($item->remaining <= 0)
                                                <span class="inline-block bg-error/10 text-error font-label-sm px-3 py-1 rounded-full">Habis</span>
                                            @elseif($item->remaining <= 5)
                                                <span class="inline-block bg-warning/10 text-warning font-label-sm px-3 py-1 rounded-full">Menipis</span>
                                            @else
                                                <span class="inline-block bg-success/10 text-success font-label-sm px-3 py-1 rounded-full">Aman</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-on-surface-variant">Belum ada data stok.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 pt-4 border-t border-outline-variant/30 text-center">
                        <a class="text-secondary font-label-md hover:text-primary transition-colors inline-flex items-center gap-1" href="{{ route('seller.stock.index') }}">
                            Lihat Semua Stok <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </div>

                {{-- RECENT PENJUALAN --}}
                <div class="glass-card p-md">
                    <h2 class="font-headline-sm text-primary mb-6">Penjualan Terakhir</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left font-body-sm">
                            <thead>
                                <tr class="text-on-surface-variant border-b border-outline-variant/30">
                                    <th class="pb-3 font-medium">Tanggal</th>
                                    <th class="pb-3 font-medium">Produk</th>
                                    <th class="pb-3 font-medium text-right">Qty</th>
                                    <th class="pb-3 font-medium text-right">Total</th>
                                    <th class="pb-3 font-medium text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/20">
                                @forelse ($recentSales as $sale)
                                    <tr class="hover:bg-surface-variant/30 transition-colors">
                                        <td class="py-4 text-on-surface-variant">{{ $sale->created_at->format('d M, H:i') }}</td>
                                        <td class="py-4 font-medium text-primary">{{ $sale->details->count() }} Macam Item</td>
                                        <td class="py-4 text-right">{{ $sale->details->sum('quantity') }}</td>
                                        <td class="py-4 text-right">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                                        <td class="py-4 text-center">
                                            @if($sale->is_settled)
                                                <span class="inline-block bg-success/10 text-success font-label-sm px-3 py-1 rounded-full">Sudah Disetor</span>
                                            @else
                                                <span class="inline-block bg-surface-container text-on-surface font-label-sm px-3 py-1 rounded-full border border-outline-variant/50">Dicatat</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-on-surface-variant">
                                            Belum ada penjualan. <a href="{{ route('seller.sales.create') }}" class="text-brand-accent hover:underline">Catat penjualan pertama</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 pt-4 border-t border-outline-variant/30 text-center">
                        <a class="text-secondary font-label-md hover:text-primary transition-colors inline-flex items-center gap-1" href="{{ route('seller.sales.history') }}">
                            Lihat Semua <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN (1/3 width) --}}
            <div class="lg:col-span-1">
                {{-- NOTIFIKASI AKTIF --}}
                <div class="glass-card p-md h-full">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-headline-sm text-primary">Notifikasi Aktif</h2>
                        <span class="w-2 h-2 rounded-full bg-error animate-pulse"></span>
                    </div>
                    <ul class="space-y-4">
                        @forelse ($notifications as $notif)
                            <li class="bg-surface-container-low p-4 rounded-lg border-l-4 {{ $notif->type === 'urgent' ? 'border-error' : ($notif->type === 'warning' ? 'border-warning' : 'border-accent') }} flex gap-3 shadow-sm">
                                <span class="material-symbols-outlined {{ $notif->type === 'urgent' ? 'text-error' : ($notif->type === 'warning' ? 'text-warning' : 'text-accent') }} mt-0.5" style="font-variation-settings: 'FILL' 1;">
                                    @if($notif->type === 'urgent')
                                        error
                                    @elseif($notif->type === 'warning')
                                        warning
                                    @else
                                        info
                                    @endif
                                </span>
                                <div>
                                    <p class="font-body-sm text-[13px] font-bold text-primary mb-1">{{ $notif->message }}</p>
                                    <p class="font-label-sm text-on-surface-variant text-[11px]">{{ $notif->created_at->diffForHumans() }}</p>
                                </div>
                            </li>
                        @empty
                            <li class="text-center py-8 text-on-surface-variant">
                                <span class="material-symbols-outlined text-[48px] text-outline mb-sm block">notifications_off</span>
                                <p class="font-body-sm">Tidak ada notifikasi aktif.</p>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </main>
</x-layout.seller>
