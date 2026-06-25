<x-layout.seller title="Status Retur">
    <x-card padding="none">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant/30">
                <tr>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Tanggal</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Produk</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Qty</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Alasan</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($returns as $return)
                    <tr>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $return->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 font-label-md text-label-md">{{ $return->variant->product->name ?? '-' }}</td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $return->quantity }}</td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ Str::limit($return->reason, 30) }}</td>
                        <td class="px-4 py-3">
                            <x-ui.badge :variant="match($return->status->value) {
                                'pending' => 'warning',
                                'approved' => 'success',
                                'rejected' => 'error',
                                'shipped' => 'default',
                            }" size="sm">{{ $return->status->value }}</x-ui.badge>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                            Belum ada pengajuan retur.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div class="mt-md">
        {{ $returns->links() }}
    </div>
</x-layout.seller>
