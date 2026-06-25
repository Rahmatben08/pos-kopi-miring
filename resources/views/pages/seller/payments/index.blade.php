<x-layout.seller title="Tagihan Pembayaran">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-md mb-lg">
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Total Tagihan</p>
            <p class="font-headline-sm text-headline-sm text-primary">Rp {{ number_format($payments->where('status', 'unpaid')->sum('amount'), 0, ',', '.') }}</p>
        </x-card>
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Sudah Dibayar</p>
            <p class="font-headline-sm text-headline-sm text-success">Rp {{ number_format($payments->where('status', 'paid')->sum('amount'), 0, ',', '.') }}</p>
        </x-card>
        <x-card padding="md">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-xs">Jatuh Tempo</p>
            <p class="font-headline-sm text-headline-sm text-error">Rp {{ number_format($payments->where('status', 'overdue')->sum('amount'), 0, ',', '.') }}</p>
        </x-card>
    </div>

    <x-card padding="none">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant/30">
                <tr>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Jumlah</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Jatuh Tempo</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Dibayar</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($payments as $payment)
                    <tr>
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
                        <td colspan="4" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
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
</x-layout.seller>
