<x-layout.admin title="Audit Log">
    <main class="flex-1 p-margin-mobile md:p-margin-desktop bg-surface-container-lowest min-h-screen">
        {{-- Page Header --}}
        <header class="mb-lg flex justify-between items-end border-b border-surface-variant pb-md">
            <div>
                <h2 class="font-display-lg text-headline-md text-on-surface mb-2">Audit Log Sistem</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Review detailed system interactions, configuration changes, and security events.</p>
            </div>
            <div class="flex items-center gap-3">
                <button class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
            </div>
        </header>

        {{-- Key Statistics (Bento Grid Style) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-lg">
            {{-- Card 1: Total Logs --}}
            <div class="bg-surface-container-low rounded-2xl p-md shadow-level-1 hover:shadow-level-2 transition-shadow duration-300 border border-surface-variant/50">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center">
                        <span class="material-symbols-outlined">article</span>
                    </div>
                    <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Log Entries Today</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-headline-sm text-display-lg-mobile text-on-surface">{{ $logs->total() }}</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">entries</span>
                </div>
            </div>

            {{-- Card 2: Critical Events --}}
            <div class="bg-surface-container-low rounded-2xl p-md shadow-level-1 hover:shadow-level-2 transition-shadow duration-300 border border-surface-variant/50 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-32 h-32 bg-error-container/20 rounded-bl-full -mr-10 -mt-10"></div>
                <div class="flex items-center gap-3 mb-4 relative z-10">
                    <div class="w-10 h-10 rounded-full bg-error-container text-on-error-container flex items-center justify-center">
                        <span class="material-symbols-outlined">gpp_bad</span>
                    </div>
                    <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Critical Events</span>
                </div>
                <div class="flex items-baseline gap-2 relative z-10">
                    <span class="font-headline-sm text-display-lg-mobile text-error">0</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">events</span>
                </div>
            </div>

            {{-- Card 3: Active Users --}}
            <div class="bg-surface-container-low rounded-2xl p-md shadow-level-1 hover:shadow-level-2 transition-shadow duration-300 border border-surface-variant/50">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center">
                        <span class="material-symbols-outlined">group</span>
                    </div>
                    <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Active Users</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-headline-sm text-display-lg-mobile text-on-surface">{{ $logs->pluck('user_id')->unique()->count() }}</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">users</span>
                </div>
            </div>
        </div>

        {{-- Audit Log Table --}}
        <x-card padding="none">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low border-b border-outline-variant/30">
                    <tr>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Waktu</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">User</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Aksi</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Model</th>
                        <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-surface-container-low transition-colors border-l-4 {{ $log->user?->role === 'super_admin' ? 'border-purple-500' : ($log->user?->role === 'admin' ? 'border-orange-500' : 'border-green-500') }}">
                            <td class="px-4 py-3 font-body-sm text-body-sm">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3 font-label-md text-label-md">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="px-4 py-3">
                                <x-ui.badge size="sm" :variant="$log->action === 'delete' ? 'error' : ($log->action === 'create' ? 'success' : 'warning')">{{ $log->action }}</x-ui.badge>
                            </td>
                            <td class="px-4 py-3 font-body-sm text-body-sm text-on-surface-variant">{{ class_basename($log->model_type) }}</td>
                            <td class="px-4 py-3">
                                <button class="text-brand-gold hover:text-brand-gold/80 transition-colors" onclick="this.parentElement.parentElement.classList.toggle('expanded')">
                                    <span class="material-symbols-outlined expand-icon transition-transform">expand_more</span>
                                </button>
                            </td>
                        </tr>
                        <tr class="json-detail">
                            <td colspan="5" class="px-4 py-3 bg-surface-container-lowest">
                                <pre class="text-xs text-on-surface-variant overflow-x-auto">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant">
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
    </main>

    <style>
        .json-detail {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        .expanded .json-detail {
            max-height: 500px;
        }
        .expanded .expand-icon {
            transform: rotate(180deg);
        }
    </style>
</x-layout.admin>
