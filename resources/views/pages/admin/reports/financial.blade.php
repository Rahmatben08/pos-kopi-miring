<x-layout.admin title="Laporan Keuangan">
    <form action="{{ route('admin.reports.financial') }}" method="GET" class="mb-lg">
        <div class="flex flex-col sm:flex-row gap-sm items-end">
            <x-ui.input name="date_from" label="Dari" type="date" :value="$dateFrom" />
            <x-ui.input name="date_to" label="Sampai" type="date" :value="$dateTo" />
            <x-ui.button variant="primary">
                <x-icon name="date_range" class="text-[18px]" />
                Tampilkan
            </x-ui.button>
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-md mb-lg">
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Total Penjualan</p>
            <p class="font-headline-md text-headline-md text-primary">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
        </x-card>
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Total Pembayaran Masuk</p>
            <p class="font-headline-md text-headline-md text-success">Rp {{ number_format($totalPayments, 0, ',', '.') }}</p>
        </x-card>
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Avg per Hari</p>
            <p class="font-headline-md text-headline-md text-primary">Rp {{ number_format($salesByDay->avg('total'), 0, ',', '.') }}</p>
        </x-card>
    </div>

    <x-card>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-md">Penjualan per Hari</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-outline-variant/30">
                        <th class="py-2 font-label-md text-label-md text-on-surface-variant">Tanggal</th>
                        <th class="py-2 font-label-md text-label-md text-on-surface-variant text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($salesByDay as $day)
                        <tr>
                            <td class="py-2 font-body-sm text-body-sm">{{ \Carbon\Carbon::parse($day->sale_date)->format('d M Y') }}</td>
                            <td class="py-2 font-body-sm text-body-sm text-right">Rp {{ number_format($day->total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="py-4 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</x-layout.admin>
