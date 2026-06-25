<x-layout.admin title="Detail User - {{ $user->name }}">
    <style>
        .shadow-ambient { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
    </style>

    <div class="max-w-5xl mx-auto">
        {{-- Page Header --}}
        <div class="mb-lg">
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Detail User</h2>
            <p class="font-body-sm text-on-surface-variant">Informasi lengkap pengguna sistem</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
            {{-- Profile Card --}}
            <div class="md:col-span-1">
                <div class="bg-surface-container-lowest rounded-2xl p-lg shadow-ambient text-center border border-surface-variant">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=C8892A&color=fff&size=96" alt="" class="w-24 h-24 rounded-full mx-auto mb-md shadow-md">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-2">{{ $user->name }}</h3>
                    <p class="font-body-sm text-on-surface-variant mb-4">{{ $user->email }}</p>
                    <div class="flex flex-col gap-2 mb-4">
                        @php
                            $roleColors = [
                                'super_admin' => 'bg-purple-100 text-purple-800',
                                'admin' => 'bg-orange-100 text-orange-800',
                                'manager' => 'bg-blue-100 text-blue-800',
                                'produksi' => 'bg-green-100 text-green-800',
                                'seller' => 'bg-accent/20 text-accent',
                            ];
                        @endphp
                        <span class="px-3 py-1.5 {{ $roleColors[$user->role->value] ?? 'bg-gray-100 text-gray-800' }} rounded-full text-xs font-semibold uppercase">{{ $user->role->label() }}</span>
                        @if ($user->status->value === 'active')
                            <span class="flex items-center justify-center gap-1.5 text-success font-semibold">
                                <span class="w-2 h-2 bg-success rounded-full"></span> Aktif
                            </span>
                        @elseif ($user->status->value === 'pending')
                            <span class="flex items-center justify-center gap-1.5 text-warning font-semibold">
                                <span class="w-2 h-2 bg-warning rounded-full"></span> Pending
                            </span>
                        @else
                            <span class="flex items-center justify-center gap-1.5 text-error font-semibold">
                                <span class="w-2 h-2 bg-error rounded-full"></span> Nonaktif
                            </span>
                        @endif
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-surface border border-outline-variant text-primary font-label-md rounded-lg hover:bg-surface-variant transition-colors">
                        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                        Kembali
                    </a>
                </div>
            </div>

            {{-- Detail Information --}}
            <div class="md:col-span-2 space-y-lg">
                {{-- Account Information --}}
                <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-ambient border border-surface-variant">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-accent">account_circle</span>
                        Informasi Akun
                    </h3>
                    <dl class="space-y-4">
                        <div class="flex justify-between py-3 border-b border-outline-variant/20">
                            <dt class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px]">person</span>
                                Nama Lengkap
                            </dt>
                            <dd class="font-body-md text-body-md text-primary font-medium">{{ $user->name }}</dd>
                        </div>
                        <div class="flex justify-between py-3 border-b border-outline-variant/20">
                            <dt class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px]">mail</span>
                                Email
                            </dt>
                            <dd class="font-body-md text-body-md text-primary">{{ $user->email }}</dd>
                        </div>
                        <div class="flex justify-between py-3 border-b border-outline-variant/20">
                            <dt class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                Terdaftar Sejak
                            </dt>
                            <dd class="font-body-md text-body-md text-primary">{{ $user->created_at->format('d M Y, H:i') }} WIB</dd>
                        </div>
                        <div class="flex justify-between py-3">
                            <dt class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px]">verified</span>
                                Email Terverifikasi
                            </dt>
                            <dd class="font-body-md text-body-md">
                                @if ($user->email_verified_at)
                                    <span class="text-success font-medium">{{ $user->email_verified_at->format('d M Y') }}</span>
                                @else
                                    <span class="text-warning font-medium">Belum Terverifikasi</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>

                {{-- Seller Profile (if exists) --}}
                @if ($user->sellerProfile)
                    <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-ambient border border-surface-variant">
                        <h3 class="font-headline-sm text-headline-sm text-primary mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined text-accent">storefront</span>
                            Profil Toko
                        </h3>
                        <dl class="space-y-4">
                            <div class="flex justify-between py-3 border-b border-outline-variant/20">
                                <dt class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px]">store</span>
                                    Nama Toko
                                </dt>
                                <dd class="font-body-md text-body-md text-primary font-medium">{{ $user->sellerProfile->store_name ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between py-3 border-b border-outline-variant/20">
                                <dt class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px]">location_on</span>
                                    Kota
                                </dt>
                                <dd class="font-body-md text-body-md text-primary">{{ $user->sellerProfile->city ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between py-3">
                                <dt class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px]">phone</span>
                                    WhatsApp
                                </dt>
                                <dd class="font-body-md text-body-md text-primary">{{ $user->sellerProfile->whatsapp ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layout.admin>
