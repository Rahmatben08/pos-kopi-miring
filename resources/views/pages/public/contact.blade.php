<x-layout.public title="Hubungi Kami">
    <main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-xl flex flex-col gap-xl">
        {{-- Page Header --}}
        <section class="text-center max-w-2xl mx-auto space-y-sm">
            <span class="block text-brand-gold font-label-md text-label-md uppercase tracking-widest">HUBUNGI KAMI</span>
            <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary-container">Ada Pertanyaan? Kami Siap Membantu</h1>
            <p class="font-body-lg text-on-surface-variant">Pilih cara yang paling mudah untuk menghubungi tim Kopi Miring</p>
        </section>

        {{-- Contact Cards Row --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            {{-- Card 1: WhatsApp --}}
            <div class="bg-surface rounded-2xl p-md shadow-artisan hover:shadow-artisan-hover transition-shadow duration-300 flex flex-col items-center text-center relative border border-transparent hover:border-whatsapp-green/20">
                <div class="absolute -top-3 right-md bg-whatsapp-green text-white px-3 py-1 rounded-full font-label-sm text-label-sm shadow-sm">Tercepat</div>
                <div class="w-16 h-16 rounded-full bg-whatsapp-green/10 flex items-center justify-center text-whatsapp-green mb-sm">
                    <span class="material-symbols-outlined" style="font-size: 32px;">forum</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary-container mb-xs">WhatsApp</h3>
                <p class="font-body-sm text-on-surface-variant mb-md flex-grow">Respon cepat di jam kerja</p>
                <p class="font-label-md text-primary-container mb-md">+62 811-7890-1234</p>
                <a class="w-full py-3 rounded-lg font-label-md text-white bg-whatsapp-green hover:bg-opacity-90 transition-colors text-center" href="#">Chat Sekarang</a>
            </div>

            {{-- Card 2: Email --}}
            <div class="bg-surface rounded-2xl p-md shadow-artisan hover:shadow-artisan-hover transition-shadow duration-300 flex flex-col items-center text-center border border-transparent hover:border-brand-gold/20">
                <div class="w-16 h-16 rounded-full bg-brand-gold/10 flex items-center justify-center text-brand-gold mb-sm">
                    <span class="material-symbols-outlined" style="font-size: 32px;">mail</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary-container mb-xs">Email</h3>
                <p class="font-body-sm text-on-surface-variant mb-md flex-grow">Untuk pertanyaan detail atau kerjasama</p>
                <p class="font-label-md text-primary-container mb-md">halo@kopimiring.id</p>
                <a class="w-full py-3 rounded-lg font-label-md text-white bg-brand-gold hover:bg-opacity-90 transition-colors text-center" href="#">Kirim Email</a>
            </div>

            {{-- Card 3: Office --}}
            <div class="bg-surface rounded-2xl p-md shadow-artisan hover:shadow-artisan-hover transition-shadow duration-300 flex flex-col items-center text-center border border-transparent hover:border-primary-container/20">
                <div class="w-16 h-16 rounded-full bg-primary-container/10 flex items-center justify-center text-primary-container mb-sm">
                    <span class="material-symbols-outlined" style="font-size: 32px;">location_on</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary-container mb-xs">Kunjungi Kantor</h3>
                <p class="font-body-sm text-on-surface-variant mb-md flex-grow">Jl. Demang Lebar Daun No. 88, Palembang</p>
                <a class="w-full py-3 rounded-lg font-label-md text-primary-container border border-primary-container hover:bg-primary-container/5 transition-colors mt-auto text-center" href="#">Lihat di Maps</a>
            </div>
        </section>

        {{-- Contact Form & FAQ Section --}}
        <section class="flex flex-col lg:flex-row gap-xl">
            {{-- Left: Contact Form (55%) --}}
            <div class="w-full lg:w-[55%] bg-surface rounded-3xl p-lg shadow-artisan">
                <h2 class="font-headline-md text-headline-md text-primary-container mb-lg">Kirim Pesan Langsung</h2>
                <form class="space-y-md" action="#" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-xs">Nama Lengkap</label>
                            <input name="name" class="w-full rounded-lg border border-outline-variant bg-transparent px-4 py-3 font-body-md text-primary focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-colors" placeholder="Masukkan nama Anda" type="text" required />
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-xs">Email</label>
                            <input name="email" class="w-full rounded-lg border border-outline-variant bg-transparent px-4 py-3 font-body-md text-primary focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-colors" placeholder="alamat@email.com" type="email" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-xs">Nomor WhatsApp</label>
                            <div class="flex rounded-lg border border-outline-variant focus-within:border-brand-gold focus-within:ring-1 focus-within:ring-brand-gold transition-colors overflow-hidden">
                                <span class="bg-surface-container-highest px-4 py-3 font-body-md text-on-surface-variant border-r border-outline-variant">+62</span>
                                <input name="phone" class="w-full bg-transparent border-none px-4 py-3 font-body-md text-primary focus:ring-0 outline-none" placeholder="812-3456-7890" type="tel" />
                            </div>
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface-variant mb-xs">Topik Pertanyaan</label>
                            <select name="topic" class="w-full rounded-lg border border-outline-variant bg-transparent px-4 py-3 font-body-md text-primary focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-colors appearance-none">
                                <option>Informasi Produk</option>
                                <option>Pendaftaran Seller</option>
                                <option>Kemitraan</option>
                                <option>Complaint</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-label-sm text-label-sm text-on-surface-variant mb-xs">Pesan</label>
                        <textarea name="message" class="w-full rounded-lg border border-outline-variant bg-transparent px-4 py-3 font-body-md text-primary focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-colors resize-none" placeholder="Tuliskan pesan Anda secara detail..." rows="5" required></textarea>
                    </div>
                    <div class="flex items-start gap-sm">
                        <input class="mt-1 rounded border-outline-variant text-brand-gold focus:ring-brand-gold bg-transparent cursor-pointer" id="agreement" name="agreement" type="checkbox" />
                        <label class="font-body-sm text-on-surface-variant cursor-pointer" for="agreement">
                            Saya setuju bahwa data yang saya kirimkan akan digunakan untuk keperluan komunikasi terkait pertanyaan saya sesuai dengan Kebijakan Privasi Kopi Miring.
                        </label>
                    </div>
                    <button class="w-full md:w-auto px-xl py-3 rounded-lg font-label-md text-white bg-brand-gold hover:bg-opacity-90 transition-colors shadow-sm" type="submit">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            {{-- Right: FAQ Mini Section (45%) --}}
            <div class="w-full lg:w-[45%] flex flex-col gap-lg">
                <div>
                    <h2 class="font-headline-md text-headline-md text-primary-container mb-sm">Pertanyaan Populer</h2>
                    <p class="font-body-md text-on-surface-variant mb-md">Temukan jawaban cepat untuk pertanyaan yang sering diajukan.</p>
                </div>
                <div class="space-y-4">
                    {{-- FAQ Item 1 --}}
                    <details class="group border border-outline-variant rounded-xl bg-surface overflow-hidden">
                        <summary class="w-full flex justify-between items-center p-md text-left cursor-pointer font-label-md text-primary-container">
                            Bagaimana cara daftar jadi seller Kopi Miring?
                            <span class="material-symbols-outlined text-brand-gold group-open:rotate-180 transition-transform">expand_more</span>
                        </summary>
                        <div class="px-md pb-md">
                            <p class="font-body-sm text-on-surface-variant">Anda dapat mendaftar melalui form 'Pendaftaran Seller' di halaman ini, atau menghubungi tim Kemitraan kami via WhatsApp. Kami akan memandu Anda melalui proses verifikasi dan onboarding.</p>
                        </div>
                    </details>
                    {{-- FAQ Item 2 --}}
                    <details class="group border border-outline-variant rounded-xl bg-surface hover:bg-surface-container-lowest transition-colors overflow-hidden">
                        <summary class="w-full flex justify-between items-center p-md text-left cursor-pointer font-label-md text-primary-container">
                            Apakah melayani pengiriman ke luar kota?
                            <span class="material-symbols-outlined text-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
                        </summary>
                        <div class="px-md pb-md hidden group-open:block">
                            <p class="font-body-sm text-on-surface-variant">Ya, kami melayani pengiriman ke seluruh Indonesia melalui kurir terpercaya dengan estimasi 3-7 hari kerja.</p>
                        </div>
                    </details>
                    {{-- FAQ Item 3 --}}
                    <details class="group border border-outline-variant rounded-xl bg-surface hover:bg-surface-container-lowest transition-colors overflow-hidden">
                        <summary class="w-full flex justify-between items-center p-md text-left cursor-pointer font-label-md text-primary-container">
                            Berapa minimum order untuk harga grosir?
                            <span class="material-symbols-outlined text-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
                        </summary>
                        <div class="px-md pb-md hidden group-open:block">
                            <p class="font-body-sm text-on-surface-variant">Minimum order untuk harga grosir adalah 10kg per varian produk. Hubungi kami untuk penawaran khusus.</p>
                        </div>
                    </details>
                    {{-- FAQ Item 4 --}}
                    <details class="group border border-outline-variant rounded-xl bg-surface hover:bg-surface-container-lowest transition-colors overflow-hidden">
                        <summary class="w-full flex justify-between items-center p-md text-left cursor-pointer font-label-md text-primary-container">
                            Bagaimana kebijakan pengembalian produk?
                            <span class="material-symbols-outlined text-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
                        </summary>
                        <div class="px-md pb-md hidden group-open:block">
                            <p class="font-body-sm text-on-surface-variant">Kami menerima pengembalian untuk produk yang rusak atau tidak sesuai dalam waktu 3 hari setelah penerimaan.</p>
                        </div>
                    </details>
                </div>

                {{-- Office Map Placeholder --}}
                <div class="mt-auto pt-lg">
                    <div class="relative w-full h-[240px] rounded-2xl bg-surface-container-high border border-outline-variant overflow-hidden flex flex-col items-center justify-center text-center p-md group cursor-pointer">
                        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#C8892A_1px,transparent_1px)] [background-size:16px_16px]"></div>
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md text-primary-container mb-sm group-hover:-translate-y-1 transition-transform">
                                <span class="material-symbols-outlined">pin_drop</span>
                            </div>
                            <p class="font-label-md text-primary-container mb-xs">Kopi Miring HQ</p>
                            <p class="font-body-sm text-on-surface-variant mb-sm max-w-[200px]">Jl. Demang Lebar Daun No. 88, Palembang</p>
                            <a class="font-label-sm text-brand-gold underline underline-offset-4 decoration-brand-gold/50 hover:decoration-brand-gold transition-colors" href="#">Klik untuk buka di Google Maps →</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-layout.public>
