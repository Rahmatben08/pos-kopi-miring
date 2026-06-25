<x-layout.seller title="Penjualan Berhasil">
    <style>
        @keyframes scale-in {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        @keyframes fade-up {
            0% { transform: translateY(20px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }
        .animate-scale-in { animation: scale-in 0.5s ease-out; }
        .animate-fade-up { animation: fade-up 0.5s ease-out 0.2s both; }
        .ambient-shadow { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
    </style>

    <div class="max-w-lg mx-auto text-center py-xl">
        <div class="bg-surface-container-lowest rounded-xl ambient-shadow p-lg border border-outline-variant/30">
            {{-- Success Icon --}}
            <div class="w-24 h-24 rounded-full bg-success/10 flex items-center justify-center mx-auto mb-md animate-scale-in">
                <span class="material-symbols-outlined text-success text-[56px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </div>

            {{-- Success Message --}}
            <div class="animate-fade-up">
                <h1 class="font-headline-md text-headline-md text-primary mb-sm">Penjualan Berhasil!</h1>
                <p class="font-body-md text-body-md text-on-surface-variant mb-lg">
                    Penjualan Anda berhasil dicatat dalam sistem. Tim admin akan segera memverifikasi transaksi Anda.
                </p>

                {{-- Info Box --}}
                <div class="bg-surface-container-low p-md rounded-lg border border-outline-variant/50 mb-lg text-left">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-accent text-[20px] mt-0.5">info</span>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant mb-1">Catatan Penting</p>
                            <p class="font-body-sm text-body-sm text-on-surface">Transaksi Anda akan diverifikasi oleh admin dalam 1x24 jam. Pastikan data yang diinput sudah benar.</p>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row justify-center gap-sm">
                    <a href="{{ route('seller.sales.create') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 border border-outline-variant rounded-lg font-label-md text-label-md text-primary hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Input Lagi
                    </a>
                    <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">dashboard</span>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout.seller>
