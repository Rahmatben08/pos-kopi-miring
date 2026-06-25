<x-layout.admin title="Audit Log">
    <x-card padding="none">
        <table class="w-full text-left">
            <thead class="bg-surface-container-low border-b border-outline-variant/30">
                <tr>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Waktu</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">User</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Aksi</th>
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Model</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($logs as $log)
                    <tr>
                        <td class="px-4 py-3 font-body-sm text-body-sm">{{ $log->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 font-label-md text-label-md">{{ $log->user?->name ?? 'System' }}</td>
                        <td class="px-4 py-3">
                            <x-ui.badge size="sm">{{ $log->action }}</x-ui.badge>
                        </td>
                        <td class="px-4 py-3 font-body-sm text-body-sm text-on-surface-variant">{{ $log->model_type }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
                            Belum ada log aktivitas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div class="mt-md">
        {{ $logs->links() }}
    </div>
</x-layout.admin>
