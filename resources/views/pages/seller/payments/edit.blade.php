<x-layout.seller title="Upload Bukti Pembayaran">
    <div class="mb-lg">
        <h2 class="font-headline-md text-headline-md text-primary mb-2">Upload Bukti Pembayaran</h2>
        <p class="font-body-sm text-on-surface-variant">Selesaikan pembayaran tagihan Anda sebesar Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
    </div>

    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 overflow-hidden mb-lg max-w-2xl">
        <form action="{{ route('seller.payments.update', $payment) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            
            <div class="mb-4">
                <label for="bank_name" class="block font-label-md text-label-md text-on-surface mb-2">Nama Bank</label>
                <input type="text" name="bank_name" id="bank_name" required value="{{ old('bank_name', $payment->bank_name) }}"
                    class="w-full bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                    placeholder="Contoh: BCA, Mandiri, BNI">
                @error('bank_name')
                    <p class="text-error text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="account_number" class="block font-label-md text-label-md text-on-surface mb-2">Nomor Rekening Pengirim</label>
                <input type="text" name="account_number" id="account_number" required value="{{ old('account_number', $payment->account_number) }}"
                    class="w-full bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                    placeholder="Contoh: 1234567890">
                @error('account_number')
                    <p class="text-error text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="proof" class="block font-label-md text-label-md text-on-surface mb-2">Bukti Transfer (Image)</label>
                <input type="file" name="proof" id="proof" required accept="image/*"
                    class="w-full bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                @error('proof')
                    <p class="text-error text-xs mt-1">{{ $message }}</p>
                @enderror
                @if($payment->proof_path)
                    <div class="mt-2 text-sm text-success flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">check_circle</span>
                        Bukti sudah diupload, menunggu verifikasi Admin. Anda dapat menggantinya jika perlu.
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap gap-4 justify-end">
                <a href="{{ route('seller.payments.index') }}" class="px-6 py-2 rounded-lg font-label-md text-primary border border-primary hover:bg-surface-container-high transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 rounded-lg bg-primary text-on-primary font-label-md hover:bg-primary/90 transition-colors shadow-sm">
                    Upload & Simpan
                </button>
            </div>
        </form>
    </div>
</x-layout.seller>
