<x-layout.admin title="Verifikasi Transfer">
    <x-card padding="none">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant/30">
                <tr>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Seller</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Produk</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Qty</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Total</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Status</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($sales as $sale)
                    <tr>
                        <td class="px-4 py-3 font-label-md text-label-md">{{ $sale->seller->name }}</td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $sale->variant->product->name ?? '-' }}</td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $sale->quantity }}</td>
                        <td class="px-4 py-3 font-label-md text-label-md">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <x-ui.badge :variant="$sale->status === 'paid' ? 'success' : 'warning'" size="sm">{{ $sale->status->value }}</x-ui.badge>
                        </td>
                        <td class="px-4 py-3">
                            @if ($sale->status->value === 'recorded')
                                <a href="{{ route('admin.sales.verify', $sale) }}" class="font-label-sm text-label-sm text-brand-accent hover:underline">Verifikasi</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                            Tidak ada transaksi untuk diverifikasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div class="mt-md">
        {{ $sales->links() }}
    </div>
</x-layout.admin>
