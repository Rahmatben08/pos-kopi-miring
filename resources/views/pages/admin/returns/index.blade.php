<x-layout.admin title="Retur Barang">
    <x-ui.tabs :tabs="[
        ['label' => 'Semua', 'href' => route('admin.returns.index') . '?status=', 'active' => !request('status')],
        ['label' => 'Pending', 'href' => route('admin.returns.index') . '?status=pending', 'active' => request('status') === 'pending'],
        ['label' => 'Disetujui', 'href' => route('admin.returns.index') . '?status=approved', 'active' => request('status') === 'approved'],
        ['label' => 'Ditolak', 'href' => route('admin.returns.index') . '?status=rejected', 'active' => request('status') === 'rejected'],
    ]" class="mb-md" />

    <x-card padding="none">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant/30">
                <tr>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Seller</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Produk</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Qty</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Alasan</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Status</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($returns as $return)
                    <tr>
                        <td class="px-4 py-3 font-label-md text-label-md">{{ $return->seller->name }}</td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $return->variant->product->name ?? '-' }}</td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $return->quantity }}</td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ Str::limit($return->reason, 40) }}</td>
                        <td class="px-4 py-3">
                            <x-ui.badge :variant="match($return->status->value) {
                                'pending' => 'warning',
                                'approved' => 'success',
                                'rejected' => 'error',
                                'shipped' => 'default',
                            }" size="sm">{{ $return->status->value }}</x-ui.badge>
                        </td>
                        <td class="px-4 py-3">
                            @if ($return->status->value === 'pending')
                                <a href="{{ route('admin.returns.show', $return) }}" class="font-label-sm text-label-sm text-brand-accent hover:underline">Proses</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                            Tidak ada retur ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div class="mt-md">
        {{ $returns->links() }}
    </div>
</x-layout.admin>
