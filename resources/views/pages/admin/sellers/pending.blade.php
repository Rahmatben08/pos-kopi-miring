<x-layout.admin title="Pendaftaran Seller">
    <x-card padding="none">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant/30">
                <tr>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Seller</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Toko</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Kota</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Tanggal Daftar</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($sellers as $seller)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-sm">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($seller->name) }}&background=C8892A&color=fff&size=40" alt="" class="w-10 h-10 rounded-full">
                                <div>
                                    <p class="font-label-md text-label-md">{{ $seller->name }}</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $seller->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $seller->sellerProfile->store_name ?? '-' }}</td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $seller->sellerProfile->city ?? '-' }}</td>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $seller->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-xs">
                                <form action="{{ route('admin.sellers.approve', $seller) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg hover:bg-success/10 text-success">
                                        <x-icon name="check_circle" class="text-[18px]" />
                                    </button>
                                </form>
                                <form action="{{ route('admin.sellers.reject', $seller) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg hover:bg-error/10 text-error">
                                        <x-icon name="cancel" class="text-[18px]" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                            Tidak ada pendaftaran seller baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div class="mt-md">
        {{ $sellers->links() }}
    </div>
</x-layout.admin>
