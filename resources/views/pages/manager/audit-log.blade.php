<x-layout.manager title="Audit Log">
    {{-- Page Header --}}
    <header class="mb-lg flex justify-between items-end border-b border-outline-variant/30 pb-md">
        <div>
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Audit Log Sistem</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">Tinjau aktivitas penting sistem, interaksi user, dan perubahan keamanan.</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors">
                <span class="material-symbols-outlined">filter_list</span>
            </button>
        </div>
    </header>

    {{-- Key Statistics (Bento Grid Style) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-md mb-lg">
        {{-- Card 1: Total Logs --}}
        <div class="bg-surface-container-lowest rounded-2xl p-md shadow-sm border border-outline-variant/30 hover:shadow-md transition-shadow duration-300">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center">
                    <span class="material-symbols-outlined">article</span>
                </div>
                <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Log Entries Hari Ini</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="font-headline-md text-primary">{{ $logs->total() }}</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">entri</span>
            </div>
        </div>

        {{-- Card 2: Critical Events --}}
        <div class="bg-surface-container-lowest rounded-2xl p-md shadow-sm border border-outline-variant/30 hover:shadow-md transition-shadow duration-300 relative overflow-hidden">
            <div class="absolute right-0 top-0 w-32 h-32 bg-error/5 rounded-bl-full -mr-10 -mt-10"></div>
            <div class="flex items-center gap-3 mb-4 relative z-10">
                <div class="w-10 h-10 rounded-full bg-error/10 text-error flex items-center justify-center">
                    <span class="material-symbols-outlined">gpp_bad</span>
                </div>
                <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Critical Events</span>
            </div>
            <div class="flex items-baseline gap-2 relative z-10">
                <span class="font-headline-md text-error">0</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">events</span>
            </div>
        </div>

        {{-- Card 3: Active Users --}}
        <div class="bg-surface-container-lowest rounded-2xl p-md shadow-sm border border-outline-variant/30 hover:shadow-md transition-shadow duration-300">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-brand-accent/10 text-brand-accent flex items-center justify-center">
                    <span class="material-symbols-outlined">group</span>
                </div>
                <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Active Users</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="font-headline-md text-primary">{{ $logs->pluck('user_id')->unique()->count() }}</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">users</span>
            </div>
        </div>
    </div>

    {{-- Audit Log Table --}}
    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low/50 border-b border-outline-variant/30">
                    <tr>
                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Waktu</th>
                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">User</th>
                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Aksi</th>
                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Model / Objek</th>
                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-surface-bright/50 transition-colors border-l-4 {{ $log->user?->role === 'super_admin' ? 'border-purple-500' : ($log->user?->role === 'admin' ? 'border-brand-accent' : 'border-success') }}">
                            <td class="px-6 py-4 font-body-sm text-body-sm">{{ $log->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-primary">{{ $log->user?->name ?? 'System' }}</span>
                                    @if($log->user?->role)
                                        <span class="text-[10px] uppercase bg-surface-variant text-on-surface-variant px-1.5 py-0.5 rounded">{{ $log->user->role }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $actionColor = $log->action === 'delete' ? 'text-error bg-error/10' : ($log->action === 'create' ? 'text-success bg-success/10' : 'text-warning bg-warning/10');
                                @endphp
                                <span class="inline-block px-2 py-1 rounded text-xs font-bold uppercase {{ $actionColor }}">{{ $log->action }}</span>
                            </td>
                            <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ class_basename($log->model_type) }}</td>
                            <td class="px-6 py-4">
                                <button class="text-brand-accent hover:text-brand-accent/80 transition-colors flex items-center justify-center" onclick="this.closest('tr').nextElementSibling.classList.toggle('hidden'); this.querySelector('span').classList.toggle('rotate-180')">
                                    <span class="material-symbols-outlined transition-transform duration-300">expand_more</span>
                                </button>
                            </td>
                        </tr>
                        <tr class="hidden bg-surface-container-lowest">
                            <td colspan="5" class="px-6 py-4">
                                <div class="bg-surface p-4 rounded-lg border border-outline-variant/30">
                                    <p class="font-label-sm text-on-surface-variant mb-2">Perubahan Data:</p>
                                    <pre class="text-xs text-on-surface font-mono overflow-x-auto whitespace-pre-wrap">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center font-body-sm text-body-sm text-on-surface-variant">
                                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">history</span>
                                Belum ada log aktivitas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-md">
        {{ $logs->links() }}
    </div>
</x-layout.manager>
