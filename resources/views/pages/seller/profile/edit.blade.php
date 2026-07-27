<x-layout.seller title="Edit Profil Toko">
    <style>
        .shadow-level-1 { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .shadow-level-2 { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
    </style>

    {{-- Page Header --}}
    <div class="mb-lg">
        <h2 class="font-headline-md text-headline-md text-primary mb-2">Profil Toko Saya</h2>
        <p class="font-body-sm text-on-surface-variant">Kelola informasi akun dan profil toko Anda</p>
    </div>

    <form action="{{ route('seller.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-lg">
        @csrf

        {{-- Account Info Section --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 p-md">
            <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1;">person</span>
                <h3 class="font-headline-sm text-headline-sm text-primary">Informasi Akun</h3>
            </div>
            <div class="space-y-md">
                <x-ui.input name="name" label="Nama" :value="old('name', $user->name)" required />
            </div>
        </div>

        {{-- Store Profile Section --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 p-md">
            <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1;">store</span>
                <h3 class="font-headline-sm text-headline-sm text-primary">Profil Toko</h3>
            </div>
            <div class="space-y-md">
                <x-ui.input name="store_name" label="Nama Toko" :value="old('store_name', $user->sellerProfile?->store_name)" />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <x-ui.input name="whatsapp" label="WhatsApp" :value="old('whatsapp', $user->sellerProfile?->whatsapp)" placeholder="081234567890" />
                    <x-ui.input name="city" label="Kota" :value="old('city', $user->sellerProfile?->city)" />
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-label-md text-label-md text-on-surface mb-xs">Alamat</label>
                    <textarea
                        name="address"
                        rows="3"
                        class="w-full px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:border-accent focus:ring-1 focus:ring-accent/30 transition-colors font-body-sm text-body-sm"
                        placeholder="Alamat lengkap toko..."
                    >{{ old('address', $user->sellerProfile?->address) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Photo Upload Section --}}
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant/30 p-md">
            <div class="flex items-center gap-sm mb-md border-b border-surface-variant pb-xs">
                <span class="material-symbols-outlined text-accent" style="font-variation-settings: 'FILL' 1;">photo_camera</span>
                <h3 class="font-headline-sm text-headline-sm text-primary">Foto Profil</h3>
            </div>
            <div class="flex flex-wrap items-center gap-md">
                <img
                    src="{{ $user->sellerProfile?->photo_path ? Storage::url($user->sellerProfile->photo_path) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=C8892A&color=fff&size=80' }}"
                    alt="{{ $user->name }}"
                    class="w-20 h-20 rounded-full object-cover border-2 border-accent/30"
                >
                <div>
                    <input type="file" name="photo" accept="image/*" class="hidden" id="photo-upload" />
                    <label for="photo-upload" class="cursor-pointer">
                        <span class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg font-label-md text-label-md text-primary hover:bg-surface-container transition-colors">
                            <span class="material-symbols-outlined text-[18px]">upload</span>
                            Ganti Foto
                        </span>
                    </label>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-2">JPG, PNG maksimal 2MB</p>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-wrap justify-end gap-sm">
            <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 border border-outline-variant rounded-lg font-label-md text-label-md text-primary hover:bg-surface-container transition-colors">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[18px]">save</span>
                Simpan Perubahan
            </button>
        </div>
    </form>
</x-layout.seller>
