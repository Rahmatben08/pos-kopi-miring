<x-layout.public title="Hubungi Kami">
    <div class="max-w-container-max mx-auto px-md py-xl">
        <div class="max-w-3xl mx-auto text-center mb-xl">
            <h1 class="font-display-lg text-display-lg text-primary mb-md">Hubungi Kami</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant">
                Ada pertanyaan atau butuh bantuan? Kami siap membantu Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-lg">
            <x-card padding="lg">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Kirim Pesan</h2>
                <form action="#" method="POST" class="space-y-md">
                    @csrf
                    <x-ui.input name="name" label="Nama" placeholder="Nama Anda" required />
                    <x-ui.input name="email" label="Email" type="email" placeholder="email@contoh.com" required />
                    <x-ui.input name="subject" label="Subjek" placeholder="Subjek pesan" required />
                    <div class="flex flex-col gap-1">
                        <label class="font-label-sm text-label-sm text-on-surface-variant">Pesan</label>
                        <textarea
                            name="message"
                            rows="5"
                            class="w-full px-3 py-2 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:border-brand-accent focus:ring-1 focus:ring-brand-accent/30 transition-colors"
                            placeholder="Tulis pesan Anda..."
                            required
                        ></textarea>
                    </div>
                    <x-ui.button variant="primary" size="lg">
                        <x-icon name="send" class="text-[18px]" :filled="true" />
                        Kirim Pesan
                    </x-ui.button>
                </form>
            </x-card>

            <div class="space-y-md">
                <x-card padding="lg">
                    <h2 class="font-headline-sm text-headline-sm text-primary mb-md">Informasi Kontak</h2>
                    <div class="space-y-sm">
                        <div class="flex items-start gap-sm">
                            <x-icon name="location_on" class="text-[20px] text-brand-accent mt-0.5" :filled="true" />
                            <div>
                                <p class="font-label-md text-label-md">Alamat</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Jl. Kopi Nusantara No. 42, Jakarta Selatan</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-sm">
                            <x-icon name="phone" class="text-[20px] text-brand-accent mt-0.5" :filled="true" />
                            <div>
                                <p class="font-label-md text-label-md">Telepon</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">+62 812-3456-7890</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-sm">
                            <x-icon name="email" class="text-[20px] text-brand-accent mt-0.5" :filled="true" />
                            <div>
                                <p class="font-label-md text-label-md">Email</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">info@kopimiring.id</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-sm">
                            <x-icon name="schedule" class="text-[20px] text-brand-accent mt-0.5" :filled="true" />
                            <div>
                                <p class="font-label-md text-label-md">Jam Operasional</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Senin - Jumat: 08:00 - 17:00 WIB</p>
                            </div>
                        </div>
                    </div>
                </x-card>

                <x-card padding="lg">
                    <h2 class="font-headline-sm text-headline-sm text-primary mb-sm">FAQ</h2>
                    <div class="space-y-sm">
                        <details class="group">
                            <summary class="flex items-center justify-between cursor-pointer font-label-md text-label-md py-2">
                                Bagaimana cara mendaftar sebagai seller?
                                <x-icon name="expand_more" class="text-[20px] group-open:rotate-180 transition-transform" />
                            </summary>
                            <p class="font-body-sm text-body-sm text-on-surface-variant pb-2">
                                Klik "Daftar Seller" di menu atas, isi formulir registrasi, dan tunggu verifikasi dari tim kami.
                            </p>
                        </details>
                        <details class="group">
                            <summary class="flex items-center justify-between cursor-pointer font-label-md text-label-md py-2">
                                Berapa lama pengiriman?
                                <x-icon name="expand_more" class="text-[20px] group-open:rotate-180 transition-transform" />
                            </summary>
                            <p class="font-body-sm text-body-sm text-on-surface-variant pb-2">
                                Pengiriman memakan waktu 2-5 hari kerja untuk wilayah Jabodetabek, dan 5-10 hari untuk luar kota.
                            </p>
                        </details>
                    </div>
                </x-card>
            </div>
        </div>
    </div>
</x-layout.public>
