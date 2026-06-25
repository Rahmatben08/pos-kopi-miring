<x-layout.seller title="Edit Profil Toko">
    <div class="max-w-2xl">
        <form action="{{ route('seller.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-md">
            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Informasi Akun</h2>
                <div class="space-y-md">
                    <x-ui.input name="name" label="Nama" :value="old('name', $user->name)" required />
                </div>
            </x-card>

            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Profil Toko</h2>
                <div class="space-y-md">
                    <x-ui.input name="store_name" label="Nama Toko" :value="old('store_name', $user->sellerProfile?->store_name)" />
                    <x-ui.input name="whatsapp" label="WhatsApp" :value="old('whatsapp', $user->sellerProfile?->whatsapp)" placeholder="081234567890" />
                    <x-ui.input name="city" label="Kota" :value="old('city', $user->sellerProfile?->city)" />
                    <div class="flex flex-col gap-1">
                        <label class="font-label-sm text-label-sm text-on-surface-variant">Alamat</label>
                        <textarea
                            name="address"
                            rows="3"
                            class="w-full px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:border-brand-accent focus:ring-1 focus:ring-brand-accent/30 transition-colors"
                            placeholder="Alamat toko..."
                        >{{ old('address', $user->sellerProfile?->address) }}</textarea>
                    </div>
                </div>
            </x-card>

            <x-card>
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Foto Profil</h2>
                <div class="flex items-center gap-md">
                    <img
                        src="{{ $user->sellerProfile?->photo_path ? Storage::url($user->sellerProfile->photo_path) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=C8892A&color=fff&size=80' }}"
                        alt="{{ $user->name }}"
                        class="w-20 h-20 rounded-full object-cover"
                    >
                    <div>
                        <input type="file" name="photo" accept="image/*" class="hidden" id="photo-upload" />
                        <label for="photo-upload">
                            <x-ui.button variant="outline" type="button">
                                <x-icon name="upload" class="text-[18px]" />
                                Ganti Foto
                            </x-ui.button>
                        </label>
                    </div>
                </div>
            </x-card>

            <div class="flex justify-end gap-sm">
                <x-ui.button variant="ghost" :tag="'a'" :href="route('seller.dashboard')">Batal</x-ui.button>
                <x-ui.button variant="primary" type="submit">Simpan Perubahan</x-ui.button>
            </div>
        </form>
    </div>
</x-layout.seller>
