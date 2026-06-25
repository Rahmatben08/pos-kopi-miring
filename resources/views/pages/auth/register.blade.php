<x-layout.guest title="Daftar">
    <div class="min-h-screen flex items-center justify-center bg-surface px-4 py-12">
        <div class="w-full max-w-lg">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-sm mb-6">
                    <span class="material-symbols-outlined text-brand-accent text-[32px]" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
                    <span class="font-headline-sm text-headline-sm text-primary">Kopi Miring</span>
                </a>
                <h1 class="font-headline-md text-headline-md text-primary mb-sm">Daftar Akun Baru</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Bergabung dan mulai berjualan kopi</p>
            </div>

            <x-card padding="lg">
                <div x-data="{ step: 1 }">
                    <div class="flex items-center justify-center gap-2 mb-lg">
                        @for ($i = 1; $i <= 3; $i++)
                            <div class="flex items-center">
                                <div
                                    class="w-8 h-8 rounded-full flex items-center justify-center font-label-sm text-label-sm transition-colors"
                                    :class="step >= $i ? 'bg-brand-accent text-white' : 'bg-surface-container text-on-surface-variant'"
                                >
                                    {{ $i }}
                                </div>
                                @if ($i < 3)
                                    <div class="w-12 h-0.5 mx-1" :class="step > $i ? 'bg-brand-accent' : 'bg-outline-variant'"></div>
                                @endif
                            </div>
                        @endfor
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-md">
                        @csrf

                        <div x-show="step === 1" x-transition>
                            <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Informasi Akun</h2>
                            <div class="space-y-md">
                                <x-ui.input name="name" label="Nama Lengkap" placeholder="Nama Anda" required />
                                <x-ui.input name="email" label="Email" type="email" placeholder="email@contoh.com" required />
                                <x-ui.input name="password" label="Password" type="password" placeholder="Min. 8 karakter" required />
                                <x-ui.input name="password_confirmation" label="Konfirmasi Password" type="password" placeholder="Ulangi password" required />
                            </div>
                        </div>

                        <div x-show="step === 2" x-transition>
                            <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Pilih Role</h2>
                            <div class="space-y-sm mb-md">
                                <label class="relative cursor-pointer block">
                                    <input type="radio" name="role" value="seller" class="peer sr-only" checked>
                                    <div class="p-4 rounded-lg border border-outline-variant peer-checked:border-brand-accent peer-checked:bg-brand-accent/5 transition-colors">
                                        <div class="flex items-center gap-sm">
                                            <x-icon name="store" class="text-[24px] text-brand-accent" :filled="true" />
                                            <div>
                                                <p class="font-label-md text-label-md">Seller</p>
                                                <p class="font-body-sm text-body-sm text-on-surface-variant">Berjualan kopi</p>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                                <label class="relative cursor-pointer block">
                                    <input type="radio" name="role" value="produksi" class="peer sr-only">
                                    <div class="p-4 rounded-lg border border-outline-variant peer-checked:border-brand-accent peer-checked:bg-brand-accent/5 transition-colors">
                                        <div class="flex items-center gap-sm">
                                            <x-icon name="precision_manufacturing" class="text-[24px] text-brand-accent" :filled="true" />
                                            <div>
                                                <p class="font-label-md text-label-md">Tim Produksi</p>
                                                <p class="font-body-sm text-body-sm text-on-surface-variant">Mengelola produksi</p>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div x-show="step === 3" x-transition>
                            <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Detail Toko</h2>
                            <div class="space-y-md">
                                <x-ui.input name="store_name" label="Nama Toko" placeholder="Nama toko Anda" />
                                <x-ui.input name="whatsapp" label="WhatsApp" placeholder="081234567890" />
                                <div class="flex flex-col gap-1">
                                    <label class="font-label-sm text-label-sm text-on-surface-variant">Alamat</label>
                                    <textarea
                                        name="address"
                                        rows="3"
                                        class="w-full px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:border-brand-accent focus:ring-1 focus:ring-brand-accent/30 transition-colors"
                                        placeholder="Alamat toko Anda..."
                                    ></textarea>
                                </div>
                                <x-ui.input name="city" label="Kota" placeholder="Kota" />
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-md">
                            <button
                                type="button"
                                x-show="step > 1"
                                @click="step--"
                                class="font-label-md text-label-md text-on-surface-variant hover:text-primary"
                            >
                                <x-icon name="arrow_back" class="text-[16px] inline" />
                                Kembali
                            </button>
                            <div x-show="step === 1"></div>

                            <button
                                type="button"
                                x-show="step < 3"
                                @click="step++"
                                class="hidden"
                            ></button>

                            <x-ui.button
                                x-show="step < 3"
                                variant="primary"
                                @click="step++"
                                type="button"
                            >
                                Lanjut
                                <x-icon name="arrow_forward" class="text-[16px]" />
                            </x-ui.button>

                            <x-ui.button
                                x-show="step === 3"
                                variant="primary"
                                type="submit"
                            >
                                Daftar
                            </x-ui.button>
                        </div>
                    </form>
                </div>

                <div class="mt-md text-center">
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-brand-accent hover:underline">Masuk</a>
                    </p>
                </div>
            </x-card>
        </div>
    </div>
</x-layout.guest>
