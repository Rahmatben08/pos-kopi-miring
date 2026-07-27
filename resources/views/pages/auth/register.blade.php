<x-layout.guest title="Daftar">
    <div class="min-h-screen flex items-center justify-center bg-surface px-margin-mobile md:px-margin-desktop py-xl">
        <div class="w-full max-w-3xl">
            <div class="text-center mb-lg">
                <h1 class="font-headline-md text-headline-md text-primary mb-sm">Pendaftaran Seller Kopi Miring</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Bergabunglah dengan komunitas artisan kopi kami.</p>
            </div>

            <div class="bg-surface-container-lowest rounded-xl shadow-level1 p-md md:p-lg">
                <div x-data="{ step: 1 }">
                    {{-- Progress Bar --}}
                    <div class="flex justify-between items-center mb-xl relative">
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-px bg-outline-variant z-0"></div>
                        <div class="relative z-10 flex flex-col items-center gap-xs">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center shadow-sm" :class="step >= 1 ? 'bg-brand-gold text-white' : 'bg-surface-container-lowest border border-outline-variant text-on-surface-variant'">
                                <span class="font-label-md text-label-md">1</span>
                            </div>
                            <span class="font-label-sm text-label-sm mt-1" :class="step >= 1 ? 'text-primary font-medium' : 'text-on-surface-variant'">Info Toko</span>
                        </div>
                        <div class="relative z-10 flex flex-col items-center gap-xs">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center" :class="step >= 2 ? 'bg-brand-gold text-white shadow-sm' : 'bg-surface-container-lowest border border-outline-variant text-on-surface-variant'">
                                <span class="font-label-md text-label-md">2</span>
                            </div>
                            <span class="font-label-sm text-label-sm mt-1" :class="step >= 2 ? 'text-primary font-medium' : 'text-on-surface-variant'">Data Pemilik</span>
                        </div>
                        <div class="relative z-10 flex flex-col items-center gap-xs">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center" :class="step >= 3 ? 'bg-brand-gold text-white shadow-sm' : 'bg-surface-container-lowest border border-outline-variant text-on-surface-variant'">
                                <span class="font-label-md text-label-md">3</span>
                            </div>
                            <span class="font-label-sm text-label-sm mt-1" :class="step >= 3 ? 'text-primary font-medium' : 'text-on-surface-variant'">Verifikasi</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-md">
                        @csrf

                        {{-- Step 1: Info Toko --}}
                        <div x-show="step === 1" x-transition>
                            <div class="space-y-md">
                                <div>
                                    <label class="block font-label-md text-label-md text-primary mb-xs" for="store_name">Nama Toko</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none text-on-surface-variant">
                                            <span class="material-symbols-outlined text-[20px]">storefront</span>
                                        </div>
                                        <input class="w-full pl-10 pr-sm py-sm bg-surface-container-lowest border border-outline-variant rounded focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/50" id="store_name" name="store_name" placeholder="Masukkan nama toko artisan Anda" type="text" />
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-label-md text-label-md text-primary mb-xs" for="address">Alamat Lengkap</label>
                                    <div class="relative">
                                        <div class="absolute top-sm left-0 pl-sm flex items-start pointer-events-none text-on-surface-variant">
                                            <span class="material-symbols-outlined text-[20px]">location_on</span>
                                        </div>
                                        <textarea class="w-full pl-10 pr-sm py-sm bg-surface-container-lowest border border-outline-variant rounded focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/50 resize-none" id="address" name="address" placeholder="Jalan, RT/RW, Kelurahan..." rows="3"></textarea>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                                    <div>
                                        <label class="block font-label-md text-label-md text-primary mb-xs" for="city">Kota / Kabupaten</label>
                                        <input class="w-full pl-sm pr-sm py-sm bg-surface-container-lowest border border-outline-variant rounded focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors font-body-md text-body-md text-on-surface" id="city" name="city" placeholder="Pilih Kota/Kabupaten" type="text" />
                                    </div>

                                    <div>
                                        <label class="block font-label-md text-label-md text-primary mb-xs" for="whatsapp">Nomor WhatsApp Toko</label>
                                        <div class="flex">
                                            <span class="inline-flex items-center px-sm border border-r-0 border-outline-variant bg-surface-container-low text-on-surface-variant font-body-md text-body-md rounded-l">+62</span>
                                            <input class="w-full px-sm py-sm bg-surface-container-lowest border border-outline-variant rounded-r focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/50" id="whatsapp" name="whatsapp" placeholder="81234567890" type="tel" />
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-label-md text-label-md text-primary mb-xs">Upload Foto Toko (Tampak Depan)</label>
                                    <div class="mt-1 flex justify-center px-md md:px-lg py-lg md:py-xl border-2 border-outline-variant border-dashed rounded-lg bg-surface hover:bg-surface-container-low transition-colors cursor-pointer group">
                                        <div class="space-y-sm text-center">
                                            <span class="material-symbols-outlined text-4xl text-on-surface-variant group-hover:text-primary transition-colors">cloud_upload</span>
                                            <div class="flex text-body-sm text-on-surface-variant">
                                                <span class="relative cursor-pointer rounded-md font-medium text-primary hover:text-primary-container">
                                                    <span>Upload a file</span>
                                                    <input class="sr-only" name="store_photo" type="file" />
                                                </span>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-on-surface-variant/70">JPG/PNG max 2MB</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Step 2: Data Pemilik --}}
                        <div x-show="step === 2" x-transition>
                            <div class="space-y-md">
                                <x-ui.input name="name" label="Nama Lengkap" placeholder="Nama Anda" required />
                                <x-ui.input name="email" label="Email" type="email" placeholder="email@contoh.com" required />
                                <x-ui.input name="password" label="Password" type="password" placeholder="Min. 8 karakter" required />
                                <x-ui.input name="password_confirmation" label="Konfirmasi Password" type="password" placeholder="Ulangi password" required />
                            </div>
                        </div>

                        {{-- Step 3: Verifikasi --}}
                        <div x-show="step === 3" x-transition>
                            <div class="text-center py-lg">
                                <span class="material-symbols-outlined text-[64px] text-brand-gold mb-md block" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                                <h2 class="font-headline-sm text-headline-sm text-primary mb-sm">Siap Verifikasi</h2>
                                <p class="font-body-md text-on-surface-variant">Data Anda akan diverifikasi oleh tim kami dalam 1x24 jam.</p>
                            </div>
                        </div>

                        <div class="pt-sm flex flex-wrap justify-end gap-sm">
                            <button
                                type="button"
                                x-show="step > 1"
                                @click="step--"
                                class="font-label-md text-label-md text-on-surface-variant hover:text-primary px-sm py-xs"
                            >
                                <span class="material-symbols-outlined text-[18px] inline align-middle">arrow_back</span>
                                Kembali
                            </button>

                            <button
                                type="button"
                                x-show="step < 3"
                                @click="step++"
                                class="bg-brand-gold hover:bg-[#b07824] text-on-primary font-label-md text-label-md py-sm px-lg rounded transition-colors flex items-center gap-xs"
                            >
                                Lanjut
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </button>

                            <button
                                type="submit"
                                x-show="step === 3"
                                class="bg-brand-gold hover:bg-[#b07824] text-on-primary font-label-md text-label-md py-sm px-lg rounded transition-colors flex items-center gap-xs"
                            >
                                Daftar
                                <span class="material-symbols-outlined text-[18px]">check</span>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-md text-center">
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-brand-gold hover:underline">Masuk</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layout.guest>
