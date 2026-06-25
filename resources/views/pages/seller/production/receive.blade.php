<x-layout.seller title="Serah Terima Produksi">
    <div class="max-w-2xl">
        <x-card>
            <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Batch Produksi Diterima</h2>
            <div class="space-y-sm">
                @forelse ($receivedBatches as $batch)
                    <div class="p-4 rounded-lg border border-outline-variant/30">
                        <div class="flex items-center justify-between mb-sm">
                            <div>
                                <p class="font-label-md text-label-md">{{ $batch->variant->product->name ?? '-' }}</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $batch->variant->weight_grams }}g x {{ $batch->quantity }}</p>
                            </div>
                            <x-ui.badge :variant="$batch->status->value === 'paid' ? 'success' : 'warning'" size="sm">{{ $batch->status->value }}</x-ui.badge>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Tanggal: {{ $batch->sale_date->format('d M Y') }}</p>
                    </div>
                @empty
                    <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-md">Belum ada batch produksi.</p>
                @endforelse
            </div>
        </x-card>

        <form action="{{ route('seller.production.receive.store') }}" method="POST" class="mt-md">
            @csrf
            <x-card>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-md">Catat Serah Terima</h3>
                <div class="space-y-md">
                    <x-ui.select
                        name="sale_id"
                        label="Batch"
                        :options="$receivedBatches->pluck('id', 'id')->toArray()"
                        placeholder="Pilih batch..."
                        required
                    />
                    <x-ui.input name="notes" label="Catatan" placeholder="Catatan serah terima..." />
                </div>
                <div class="flex justify-end mt-md">
                    <x-ui.button variant="primary" type="submit">Catat</x-ui.button>
                </div>
            </x-card>
        </form>
    </div>
</x-layout.seller>
