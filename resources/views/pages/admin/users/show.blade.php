<x-layout.admin title="Detail User - {{ $user->name }}">
    <div class="max-w-3xl">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
            <div class="md:col-span-1">
                <x-card padding="lg" class="text-center">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=C8892A&color=fff&size=96" alt="" class="w-24 h-24 rounded-full mx-auto mb-md">
                    <h2 class="font-headline-sm text-headline-sm text-primary">{{ $user->name }}</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mb-sm">{{ $user->email }}</p>
                    <div class="flex justify-center gap-sm mb-sm">
                        <x-ui.badge variant="primary">{{ $user->role->label() }}</x-ui.badge>
                        <x-ui.badge :variant="$user->status === 'active' ? 'success' : 'warning'">{{ $user->status->value }}</x-ui.badge>
                    </div>
                </x-card>
            </div>
            <div class="md:col-span-2">
                <x-card>
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-md">Informasi Detail</h3>
                    <dl class="space-y-sm">
                        <div class="flex justify-between py-2 border-b border-outline-variant/20">
                            <dt class="font-label-sm text-label-sm text-on-surface-variant">Terdaftar</dt>
                            <dd class="font-body-sm text-body-sm">{{ $user->created_at->format('d M Y H:i') }}</dd>
                        </div>
                        <div class="flex justify-between py-2 border-b border-outline-variant/20">
                            <dt class="font-label-sm text-label-sm text-on-surface-variant">Email Verified</dt>
                            <dd class="font-body-sm text-body-sm">{{ $user->email_verified_at ? $user->email_verified_at->format('d M Y') : 'Belum' }}</dd>
                        </div>
                    </dl>

                    @if ($user->sellerProfile)
                        <h3 class="font-headline-sm text-headline-sm text-primary mt-lg mb-md">Profil Toko</h3>
                        <dl class="space-y-sm">
                            <div class="flex justify-between py-2 border-b border-outline-variant/20">
                                <dt class="font-label-sm text-label-sm text-on-surface-variant">Nama Toko</dt>
                                <dd class="font-body-sm text-body-sm">{{ $user->sellerProfile->store_name ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between py-2 border-b border-outline-variant/20">
                                <dt class="font-label-sm text-label-sm text-on-surface-variant">WhatsApp</dt>
                                <dd class="font-body-sm text-body-sm">{{ $user->sellerProfile->whatsapp ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between py-2 border-b border-outline-variant/20">
                                <dt class="font-label-sm text-label-sm text-on-surface-variant">Kota</dt>
                                <dd class="font-body-sm text-body-sm">{{ $user->sellerProfile->city ?? '-' }}</dd>
                            </div>
                        </dl>
                    @endif
                </x-card>
            </div>
        </div>

        <div class="mt-md">
            <x-ui.button variant="ghost" :tag="'a'" :href="route('admin.users.index')">
                <x-icon name="arrow_back" class="text-[16px]" />
                Kembali
            </x-ui.button>
        </div>
    </div>
</x-layout.admin>
