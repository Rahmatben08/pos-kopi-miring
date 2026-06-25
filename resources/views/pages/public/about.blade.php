<x-layout.public title="Tentang Kami">
    <div class="max-w-container-max mx-auto px-md py-xl">
        <div class="max-w-3xl mx-auto text-center mb-xl">
            <h1 class="font-display-lg text-display-lg text-primary mb-md">Tentang Kopi Miring</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant">
                Kopi Miring adalah platform yang menghubungkan petani kopi Indonesia langsung dengan para penikmat kopi di seluruh nusantara.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-lg mb-xl">
            <x-card padding="lg">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-sm">Visi Kami</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    Menjadi platform terdepan yang memberdayakan petani kopi Indonesia dan menyajikan kopi berkualitas tinggi ke seluruh dunia.
                </p>
            </x-card>
            <x-card padding="lg">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-sm">Misi Kami</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    Menjamin kualitas biji kopi dari hulu ke hilir, memberikan harga yang adil kepada petani, dan pengalaman terbaik bagi pelanggan.
                </p>
            </x-card>
        </div>

        <div class="text-center">
            <h2 class="font-headline-md text-headline-md text-primary mb-lg">Nilai-Nilai Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
                <x-card padding="lg" class="text-center">
                    <div class="w-16 h-16 rounded-full bg-brand-accent/10 flex items-center justify-center mx-auto mb-md">
                        <x-icon name="eco" class="text-[32px] text-brand-accent" :filled="true" />
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-sm">Keberlanjutan</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Mendukung praktik pertanian yang ramah lingkungan</p>
                </x-card>
                <x-card padding="lg" class="text-center">
                    <div class="w-16 h-16 rounded-full bg-brand-accent/10 flex items-center justify-center mx-auto mb-md">
                        <x-icon name="verified" class="text-[32px] text-brand-accent" :filled="true" />
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-sm">Kualitas</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Hanya kopi berkualitas tinggi yang kami jual</p>
                </x-card>
                <x-card padding="lg" class="text-center">
                    <div class="w-16 h-16 rounded-full bg-brand-accent/10 flex items-center justify-center mx-auto mb-md">
                        <x-icon name="handshake" class="text-[32px] text-brand-accent" :filled="true" />
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-sm">Keadilan</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Harga yang adil untuk petani dan pelanggan</p>
                </x-card>
            </div>
        </div>
    </div>
</x-layout.public>
