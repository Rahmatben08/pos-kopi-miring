<x-layout.admin title="Tagihan Pembayaran">
    <x-card padding="none">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant/30">
                <tr>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Seller</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Jumlah</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Jatuh Tempo</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Dibayar</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($payments as $payment)
                    <tr>
                        <td class="px-4 py-3 font-label-md text-label-md">{{ $payment->seller->name }}</td>
                        <td class="px-4 py-3 font-label-md text-label-md">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $payment->due_date->format('d M Y') }}</td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $payment->paid_at?->format('d M Y') ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <x-ui.badge :variant="match($payment->status->value) {
                                'paid' => 'success',
                                'unpaid' => 'warning',
                                'overdue' => 'error',
                            }" size="sm">{{ $payment->status->value }}</x-ui.badge>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                            Tidak ada tagihan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div class="mt-md">
        {{ $payments->links() }}
    </div>
</x-layout.admin>
