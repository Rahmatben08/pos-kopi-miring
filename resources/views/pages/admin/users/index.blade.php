<x-layout.admin title="Manajemen User">
    <form action="{{ route('admin.users.index') }}" method="GET" class="mb-md">
        <div class="flex flex-col sm:flex-row gap-sm">
            <div class="flex-1">
                <x-ui.input name="search" placeholder="Cari user..." :value="request('search')" />
            </div>
            <x-ui.select
                name="role"
                :options="[
                    '' => 'Semua Role',
                    'super_admin' => 'Super Admin',
                    'admin' => 'Admin',
                    'manager' => 'Manajer',
                    'seller' => 'Seller',
                    'produksi' => 'Produksi',
                ]"
                :value="request('role')"
            />
            <x-ui.button variant="secondary">
                <x-icon name="filter_list" class="text-[18px]" />
                Filter
            </x-ui.button>
        </div>
    </form>

    <x-card padding="none">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant/30">
                <tr>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">User</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Role</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Status</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Terdaftar</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-sm">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=C8892A&color=fff&size=40" alt="" class="w-10 h-10 rounded-full">
                                <div>
                                    <p class="font-label-md text-label-md">{{ $user->name }}</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <x-ui.badge variant="primary" size="sm">{{ $user->role->label() }}</x-ui.badge>
                        </td>
                        <td class="px-4 py-3">
                            <x-ui.badge :variant="$user->status === 'active' ? 'success' : ($user->status === 'pending' ? 'warning' : 'error')" size="sm">{{ $user->status->value }}</x-ui.badge>
                        </td>
                        <td class="px-4 py-3 font-body-sm text-body-sm text-on-surface-variant">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-xs">
                                <a href="{{ route('admin.users.show', $user) }}" class="p-2 rounded-lg hover:bg-surface-container-low text-on-surface-variant hover:text-primary">
                                    <x-icon name="visibility" class="text-[18px]" />
                                </a>
                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg hover:bg-error/10 text-on-surface-variant hover:text-error">
                                            <x-icon name="delete" class="text-[18px]" />
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                            Belum ada user.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div class="mt-md">
        {{ $users->links() }}
    </div>
</x-layout.admin>
