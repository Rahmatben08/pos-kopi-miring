<x-layout.admin title="Verifikasi Retur">
    <div class="max-w-2xl">
        <x-card class="mb-md">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-md">Detail Retur</h3>
            <dl class="space-y-sm">
                <div class="flex justify-between py-2 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Seller</dt>
                    <dd class="font-body-sm text-body-sm">{{ $return->seller->name }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Produk</dt>
                    <dd class="font-body-sm text-body-sm">{{ $return->variant->product->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Varian</dt>
                    <dd class="font-body-sm text-body-sm">{{ $return->variant->weight_grams }}g</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-outline-variant/20">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Kuantitas</dt>
                    <dd class="font-body-sm text-body-sm">{{ $return->quantity }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">Alasan</dt>
                    <dd class="font-body-sm text-body-sm text-right">{{ $return->reason }}</dd>
                </div>
            </dl>
        </x-card>

        <div class="flex gap-sm">
            <form action="{{ route('admin.returns.approve', $return) }}" method="POST" class="flex-1">
                @csrf
                <x-ui.button variant="success" type="submit" class="w-full">
                    <x-icon name="check_circle" class="text-[18px]" :filled="true" />
                    Setujui
                </x-ui.button>
            </form>
            <form action="{{ route('admin.returns.reject', $return) }}" method="POST" class="flex-1">
                @csrf
                <x-ui.input name="reason" placeholder="Alasan penolakan..." />
                <x-ui.button variant="danger" type="submit" class="w-full mt-sm">
                    <x-icon name="cancel" class="text-[18px]" :filled="true" />
                    Tolak
                </x-ui.button>
            </form>
        </div>
    </div>
</x-layout.admin>
