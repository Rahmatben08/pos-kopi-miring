<x-layout.admin title="Laba Rugi">
    <form action="{{ route('admin.reports.profit-loss') }}" method="GET" class="mb-lg">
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
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Total Pendapatan</p>
            <p class="font-headline-md text-headline-md text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </x-card>
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Total HPP</p>
            <p class="font-headline-md text-headline-md text-on-surface-variant">Rp {{ number_format($totalHpp, 0, ',', '.') }}</p>
        </x-card>
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Laba Kotor</p>
            <p class="font-headline-md text-headline-md {{ $grossProfit >= 0 ? 'text-success' : 'text-error' }}">Rp {{ number_format($grossProfit, 0, ',', '.') }}</p>
        </x-card>
    </div>
</x-layout.admin>
