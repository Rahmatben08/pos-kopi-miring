<x-layout.admin title="Preview Surat Order">
    <div class="max-w-3xl">
        <x-card>
            <div class="text-center mb-lg">
                <h1 class="font-display-lg-mobile text-display-lg-mobile text-primary">SURAT ORDER</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Kopi Miring Distribution</p>
            </div>

            <div class="border-t border-outline-variant/30 pt-md">
                <dl class="grid grid-cols-2 gap-sm mb-md">
                    <div>
                        <dt class="font-label-sm text-label-sm text-on-surface-variant">No. Order</dt>
                        <dd class="font-body-sm text-body-sm">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</dd>
                    </div>
                    <div>
                        <dt class="font-label-sm text-label-sm text-on-surface-variant">Tanggal</dt>
                        <dd class="font-body-sm text-body-sm">{{ $order->sale_date->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="font-label-sm text-label-sm text-on-surface-variant">Seller</dt>
                        <dd class="font-body-sm text-body-sm">{{ $order->seller->name }}</dd>
                    </div>
                    <div>
                        <dt class="font-label-sm text-label-sm text-on-surface-variant">Status</dt>
                        <dd><x-ui.badge :variant="$order->status === 'paid' ? 'success' : 'warning'" size="sm">{{ $order->status->value }}</x-ui.badge></dd>
                    </div>
                </dl>

                <table class="w-full text-left border border-outline-variant/30 rounded-lg">
                    <thead class="bg-surface-container-low">
                        <tr>
                            <th class="px-3 py-2 font-label-sm text-label-sm">Produk</th>
                            <th class="px-3 py-2 font-label-sm text-label-sm">Varian</th>
                            <th class="px-3 py-2 font-label-sm text-label-sm text-right">Qty</th>
                            <th class="px-3 py-2 font-label-sm text-label-sm text-right">Harga</th>
                            <th class="px-3 py-2 font-label-sm text-label-sm text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t border-outline-variant/20">
                            <td class="px-3 py-2 font-body-sm text-body-sm">{{ $order->variant->product->name ?? '-' }}</td>
                            <td class="px-3 py-2 font-body-sm text-body-sm">{{ $order->variant->weight_grams }}g</td>
                            <td class="px-3 py-2 font-body-sm text-body-sm text-right">{{ $order->quantity }}</td>
                            <td class="px-3 py-2 font-body-sm text-body-sm text-right">Rp {{ number_format($order->variant->selling_price, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 font-label-md text-label-md text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

                @if ($order->notes)
                    <div class="mt-md">
                        <p class="font-label-sm text-label-sm text-on-surface-variant">Catatan:</p>
                        <p class="font-body-sm text-body-sm">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </x-card>

        <div class="flex justify-end gap-sm mt-md">
            <x-ui.button variant="outline" onclick="window.print()">
                <x-icon name="print" class="text-[18px]" />
                Cetak
            </x-ui.button>
            <x-ui.button variant="ghost" :tag="'a'" :href="route('admin.orders.create')">Buat Lagi</x-ui.button>
        </div>
    </div>
</x-layout.admin>
