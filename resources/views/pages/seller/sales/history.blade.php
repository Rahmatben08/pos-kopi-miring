<x-layout.seller title="Riwayat Penjualan">
    <form action="{{ route('seller.sales.history') }}" method="GET" class="mb-md">
        <div class="flex flex-col sm:flex-row gap-sm">
            <x-ui.input name="date_from" label="Dari" type="date" :value="request('date_from')" />
            <x-ui.input name="date_to" label="Sampai" type="date" :value="request('date_to')" />
            <x-ui.button variant="primary">
                <x-icon name="filter_list" class="text-[18px]" />
                Filter
            </x-ui.button>
        </div>
    </form>

    <x-card padding="none">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant/30">
                <tr>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Tanggal</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Produk</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Qty</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Total</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($sales as $sale)
                    <tr>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $sale->sale_date->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <p class="font-label-md text-label-md">{{ $sale->variant->product->name ?? '-' }}</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $sale->variant->weight_grams }}g</p>
                        </td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $sale->quantity }}</td>
                        <td class="px-4 py-3 font-label-md text-label-md">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <x-ui.badge :variant="$sale->status->value === 'paid' ? 'success' : 'warning'" size="sm">{{ $sale->status->value }}</x-ui.badge>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                            Belum ada riwayat penjualan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div class="mt-md">
        {{ $sales->links() }}
    </div>
</x-layout.seller>
