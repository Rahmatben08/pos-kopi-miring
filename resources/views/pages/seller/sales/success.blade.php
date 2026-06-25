<x-layout.seller title="Penjualan Berhasil">
    <div class="max-w-md mx-auto text-center py-xl">
        <div class="w-20 h-20 rounded-full bg-success/10 flex items-center justify-center mx-auto mb-md">
            <x-icon name="check_circle" class="text-[48px] text-success" :filled="true" />
        </div>
        <h1 class="font-headline-md text-headline-md text-primary mb-sm">Penjualan Berhasil!</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mb-lg">
            Penjualan Anda berhasil dicatat dalam sistem. Tim admin akan segera memverifikasi transaksi Anda.
        </p>
        <div class="flex justify-center gap-sm">
            <x-ui.button :tag="'a'" :href="route('seller.sales.create')" variant="outline">
                <x-icon name="add" class="text-[18px]" />
                Input Lagi
            </x-ui.button>
            <x-ui.button :tag="'a'" :href="route('seller.dashboard')" variant="primary">
                Kembali ke Dashboard
            </x-ui.button>
        </div>
    </div>
</x-layout.seller>
