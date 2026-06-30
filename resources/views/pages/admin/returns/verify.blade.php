<x-layout.admin title="Verifikasi Retur">
    <style>
        .shadow-soft {
            box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06);
        }
    </style>

    <div class="max-w-4xl mx-auto">
        {{-- Page Header --}}
        <div class="mb-lg">
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Verifikasi Barang Retur</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Detail Retur <span class="text-secondary">#RET-{{ str_pad($return->id, 4, '0', STR_PAD_LEFT) }}</span></p>
        </div>

        {{-- Status Pipeline --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-soft p-6 mb-lg">
            <div class="flex items-center justify-between relative">
                <div class="absolute left-[10%] right-[10%] top-1/2 -translate-y-1/2 h-0.5 bg-outline-variant z-0"></div>
                <div class="absolute left-[10%] right-[50%] top-1/2 -translate-y-1/2 h-0.5 bg-accent z-0"></div>
                
                <div class="relative z-10 flex flex-col items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-accent text-white flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                    </div>
                    <span class="font-label-sm text-label-sm text-accent text-center max-w-[60px] leading-tight">Diajukan Seller</span>
                </div>
                
                <div class="relative z-10 flex flex-col items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-surface border-2 border-accent text-accent flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                    </div>
                    <span class="font-label-sm text-label-sm text-primary font-bold text-center max-w-[60px] leading-tight">Verifikasi Admin</span>
                </div>
                
                <div class="relative z-10 flex flex-col items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-surface border border-outline-variant text-outline flex items-center justify-center bg-white">
                        <span class="material-symbols-outlined text-[16px]">thumb_up</span>
                    </div>
                    <span class="font-label-sm text-[10px] text-on-surface-variant text-center max-w-[60px] leading-tight">Disetujui</span>
                </div>
                
                <div class="relative z-10 flex flex-col items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-surface border border-outline-variant text-outline flex items-center justify-center bg-white">
                        <span class="material-symbols-outlined text-[16px]">precision_manufacturing</span>
                    </div>
                    <span class="font-label-sm text-[10px] text-on-surface-variant text-center max-w-[60px] leading-tight">Produksi Proses</span>
                </div>
            </div>
        </div>

        {{-- Detail Retur --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-soft p-6 mb-lg">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Informasi Pengajuan</h3>
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-on-surface-variant font-label-sm mb-1">Seller</p>
                    <p class="font-body-md text-on-surface">{{ $return->seller->name }}</p>
                </div>
                <div>
                    <p class="text-on-surface-variant font-label-sm mb-1">Tanggal Pengajuan</p>
                    <p class="font-body-md text-on-surface">{{ $return->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-on-surface-variant font-label-sm mb-1">Produk</p>
                    <p class="font-body-md text-on-surface">{{ $return->variant->product->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-on-surface-variant font-label-sm mb-1">Varian</p>
                    <p class="font-body-md text-on-surface">{{ $return->variant->weight_grams }}g</p>
                </div>
                <div>
                    <p class="text-on-surface-variant font-label-sm mb-1">Kuantitas</p>
                    <p class="font-body-md text-on-surface">{{ $return->quantity }} pcs</p>
                </div>
                <div class="col-span-2">
                    <p class="text-on-surface-variant font-label-sm mb-1">Alasan Retur</p>
                    <p class="font-body-md text-on-surface bg-surface-container-low p-3 rounded-lg border border-outline-variant">{{ $return->reason }}</p>
                </div>
            </div>
        </div>

        {{-- Keputusan Verifikasi --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-soft p-6">
            <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Keputusan Verifikasi</h3>
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <form action="{{ route('admin.returns.approve', $return) }}" method="POST" class="bg-success/5 border border-success/30 rounded-xl p-4">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-label-sm text-on-surface-variant mb-2">Tindakan Stok</label>
                        <select name="return_action" required class="w-full px-3 py-2 bg-surface border border-outline-variant rounded-lg focus:border-success focus:ring-1 focus:ring-success outline-none text-body-sm">
                            <option value="waste">Buang / Waste (Barang Rusak)</option>
                            <option value="restock">Kembalikan ke Stok Pusat (Overstock)</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full p-3 bg-success/10 border-2 border-success rounded-xl hover:bg-success/20 transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-success text-xl">check_circle</span>
                        <span class="font-label-md text-success">Setujui Retur</span>
                    </button>
                </form>
                
                <form action="{{ route('admin.returns.reject', $return) }}" method="POST" x-data="{ showReject: false }">
                    @csrf
                    <button type="button" @click="showReject = true" class="w-full p-4 bg-error/10 border-2 border-error rounded-xl hover:bg-error/20 transition-colors flex items-center justify-center gap-3">
                        <span class="material-symbols-outlined text-error text-2xl">cancel</span>
                        <span class="font-label-md text-error">Tolak Retur</span>
                    </button>
                    
                    <div x-show="showReject" x-cloak class="mt-4 p-4 bg-error-container/50 rounded-lg border border-error/20">
                        <label class="block font-label-sm text-on-surface-variant mb-2">Alasan Penolakan</label>
                        <textarea name="reason" rows="3" class="w-full px-3 py-2 bg-surface border border-outline-variant rounded-lg focus:border-error focus:ring-1 focus:ring-error outline-none text-body-sm transition-all" placeholder="Jelaskan alasan penolakan..."></textarea>
                        <button type="submit" class="mt-3 w-full py-2 bg-error text-white rounded-lg font-label-sm hover:bg-error/90 transition-colors">Konfirmasi Penolakan</button>
                    </div>
                </form>
            </div>
            
            <div class="flex justify-end">
                <a href="{{ route('admin.returns.index') }}" class="px-6 py-2 bg-surface border border-outline-variant text-primary font-label-md rounded-lg hover:bg-surface-variant transition-colors">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</x-layout.admin>
