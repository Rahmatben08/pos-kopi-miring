<x-layout.admin title="Manajemen User">
    <style>
        .shadow-ambient { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
    </style>

    {{-- Page Header --}}
    <header class="mb-lg flex flex-col sm:flex-row sm:items-end justify-between border-b border-surface-variant pb-md gap-3">
        <div>
            <h2 class="font-headline-md text-headline-md text-on-surface mb-2">Manajemen User</h2>
            <p class="font-body-md text-on-surface-variant">Buat, kelola, dan verifikasi akun pengguna sistem.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.users.create') }}" class="px-4 py-2.5 bg-accent text-white rounded-lg hover:bg-opacity-95 transition-colors font-label-md text-label-md flex items-center justify-center gap-2 shadow-sm flex-1 sm:flex-none">
                <span class="material-symbols-outlined">person_add</span>
                Tambah User
            </a>
            <a href="{{ route('admin.sellers.pending') }}" class="px-4 py-2.5 bg-primary text-on-primary rounded-lg hover:bg-opacity-95 transition-colors font-label-md text-label-md flex items-center justify-center gap-2 shadow-sm flex-1 sm:flex-none">
                <span class="material-symbols-outlined">verified_user</span>
                Pendaftaran Seller
            </a>
        </div>
    </header>

    {{-- Role Statistics --}}
    @php
        $totalUsers = $users->total();
        $sellerCount = $users->where('role', 'seller')->count();
        $produksiCount = $users->where('role', 'produksi')->count();
        $adminCount = $users->whereIn('role', ['super_admin', 'admin', 'manager'])->count();
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-lg">
        <div class="bg-surface-container-low border border-surface-variant/50 rounded-2xl p-md">
            <span class="text-on-surface-variant font-label-md text-label-sm uppercase tracking-wider block mb-2">Total Akun</span>
            <span class="font-headline-sm text-headline-sm text-primary font-bold">{{ number_format($totalUsers) }}</span>
        </div>
        <div class="bg-surface-container-low border border-surface-variant/50 rounded-2xl p-md">
            <span class="text-on-surface-variant font-label-md text-label-sm uppercase tracking-wider block mb-2">Seller Terdaftar</span>
            <span class="font-headline-sm text-headline-sm text-secondary font-bold">{{ $sellerCount }}</span>
        </div>
        <div class="bg-surface-container-low border border-surface-variant/50 rounded-2xl p-md">
            <span class="text-on-surface-variant font-label-md text-label-sm uppercase tracking-wider block mb-2">Tim Produksi</span>
            <span class="font-headline-sm text-headline-sm text-success font-bold">{{ $produksiCount }}</span>
        </div>
        <div class="bg-surface-container-low border border-surface-variant/50 rounded-2xl p-md">
            <span class="text-on-surface-variant font-label-md text-label-sm uppercase tracking-wider block mb-2">Admin & Manajer</span>
            <span class="font-headline-sm text-headline-sm text-accent font-bold">{{ $adminCount }}</span>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form action="{{ route('admin.users.index') }}" method="GET" class="bg-surface-container-lowest rounded-xl p-4 shadow-ambient border border-surface-variant mb-gutter flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative flex-1 sm:flex-none sm:w-64">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
                <input type="text" name="search" value="{{ request('search') }}" class="w-full pl-10 pr-4 py-2 bg-surface-container border border-outline-variant rounded-lg font-body-sm text-body-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" placeholder="Cari nama atau email..." />
            </div>
            <select name="role" class="flex-1 sm:flex-none px-4 py-2 border border-outline-variant bg-transparent rounded-lg font-body-sm text-body-sm text-on-surface-variant focus:outline-none focus:border-primary transition-colors cursor-pointer">
                <option value="">Semua Peran</option>
                <option value="super_admin" @selected(request('role') === 'super_admin')>Super Admin</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin Operasional</option>
                <option value="manager" @selected(request('role') === 'manager')>Manager</option>
                <option value="produksi" @selected(request('role') === 'produksi')>Produksi</option>
                <option value="seller" @selected(request('role') === 'seller')>Seller</option>
            </select>
        </div>
        <button type="submit" class="py-2 px-6 bg-primary text-on-primary hover:bg-primary/90 rounded-lg font-label-sm transition-colors w-full sm:w-auto">Filter</button>
    </form>

    {{-- Users Table --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-surface-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low border-b border-surface-variant font-label-md text-label-sm text-on-surface-variant uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Nama Pengguna</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Peran (Role)</th>
                        <th class="py-3 px-4">Tanggal Bergabung</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="font-body-sm text-body-sm divide-y divide-surface-variant">
                    @forelse ($users as $user)
                        <tr class="hover:bg-surface-container/50 transition-colors">
                            <td class="py-3 px-4 font-semibold text-on-surface">{{ $user->name }}</td>
                            <td class="py-3 px-4 text-on-surface-variant">{{ $user->email }}</td>
                            <td class="py-3 px-4">
                                @php
                                    $roleColors = [
                                        'super_admin' => 'bg-purple-100 text-purple-800',
                                        'admin' => 'bg-orange-100 text-orange-800',
                                        'manager' => 'bg-blue-100 text-blue-800',
                                        'produksi' => 'bg-green-100 text-green-800',
                                        'seller' => 'bg-accent/20 text-accent',
                                    ];
                                @endphp
                                <span class="px-2 py-1 {{ $roleColors[$user->role->value] ?? 'bg-gray-100 text-gray-800' }} rounded-full text-[11px] font-semibold uppercase">{{ $user->role->label() }}</span>
                            </td>
                            <td class="py-3 px-4 text-on-surface-variant">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="py-3 px-4">
                                @if ($user->status->value === 'active')
                                    <span class="flex items-center gap-1.5 text-success font-semibold">
                                        <span class="w-2 h-2 bg-success rounded-full"></span> Aktif
                                    </span>
                                @elseif ($user->status->value === 'pending')
                                    <span class="flex items-center gap-1.5 text-warning font-semibold">
                                        <span class="w-2 h-2 bg-warning rounded-full"></span> Pending
                                    </span>
                                @else
                                    <span class="flex items-center gap-1.5 text-error font-semibold">
                                        <span class="w-2 h-2 bg-error rounded-full"></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.users.show', $user) }}" class="text-primary hover:text-accent font-semibold">Lihat</a>
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus user ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-error hover:text-error/80 font-semibold">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">person_off</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada user.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-lg">
        {{ $users->links() }}
    </div>
</x-layout.admin>
