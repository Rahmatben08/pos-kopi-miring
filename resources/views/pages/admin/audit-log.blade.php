@php
    // Deteksi layout berdasarkan role user yang login
    $userRole = is_object(auth()->user()->role) ? auth()->user()->role->value : auth()->user()->role;
    $layout   = $userRole === 'manager' ? 'layout.manager' : 'layout.admin';
@endphp

<x-dynamic-component :component="$layout" title="Audit Log">

<style>
    .detail-row { display: none; }
    .detail-row.open { display: table-row; }
    .rotate-icon { transition: transform 0.2s; }
    .rotated { transform: rotate(180deg); }
</style>

{{-- Page Header --}}
<div class="mb-lg flex items-end justify-between">
    <div>
        <h2 class="font-headline-md text-headline-md text-primary mb-1">Audit Log Sistem</h2>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Rekaman seluruh aktivitas CRUD & Approval secara otomatis.</p>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-md mb-lg">
    <div class="bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/30 shadow-sm">
        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2">Total Log</p>
        <p class="font-headline-sm text-headline-sm text-primary">{{ $logs->total() }}</p>
    </div>
    <div class="bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/30 shadow-sm">
        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2">Log Hari Ini</p>
        <p class="font-headline-sm text-headline-sm text-primary">{{ $logs->getCollection()->filter(fn($l) => $l->created_at->isToday())->count() }}</p>
    </div>
    <div class="bg-surface-container-lowest rounded-xl p-5 border border-outline-variant/30 shadow-sm">
        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2">User Aktif</p>
        <p class="font-headline-sm text-headline-sm text-primary">{{ $logs->getCollection()->pluck('user_id')->unique()->count() }}</p>
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="flex flex-wrap gap-sm mb-md bg-surface-container-lowest rounded-xl p-4 border border-outline-variant/30">
    <select name="action" class="flex-1 min-w-[140px] rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface">
        <option value="">Semua Aksi</option>
        <option value="created"  {{ request('action') === 'created'  ? 'selected' : '' }}>Created</option>
        <option value="updated"  {{ request('action') === 'updated'  ? 'selected' : '' }}>Updated</option>
        <option value="deleted"  {{ request('action') === 'deleted'  ? 'selected' : '' }}>Deleted</option>
    </select>
    <select name="model_type" class="flex-1 min-w-[140px] rounded-lg border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface">
        <option value="">Semua Model</option>
        @foreach(['Sale','Order','Payment','ProductReturn','ProductVariant','User','Product'] as $model)
        <option value="{{ $model }}" {{ request('model_type') === $model ? 'selected' : '' }}>{{ $model }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2 bg-primary text-on-primary rounded-lg text-sm font-medium hover:opacity-90 transition-opacity">
        Filter
    </button>
    @if(request()->hasAny(['action','model_type']))
    <a href="{{ request()->url() }}" class="px-4 py-2 border border-outline rounded-lg text-sm text-on-surface-variant hover:bg-surface-container transition-colors">
        Reset
    </a>
    @endif
</form>

{{-- Table --}}
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-surface-container border-b border-outline-variant/30 text-xs uppercase tracking-wider text-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Model</th>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3 text-center">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20 text-sm">
                @forelse ($logs as $log)
                @php
                    $actionColor = match($log->action) {
                        'created' => 'bg-[#e6f4ea] text-[#137333]',
                        'updated' => 'bg-[#FEF7E0] text-[#b06000]',
                        'deleted' => 'bg-error-container text-error',
                        default   => 'bg-surface-container text-on-surface-variant',
                    };
                    $roleColor = match($log->user?->role?->value ?? $log->user?->role ?? '') {
                        'super_admin' => 'border-l-purple-500',
                        'admin'       => 'border-l-orange-400',
                        'manager'     => 'border-l-blue-400',
                        'seller'      => 'border-l-green-500',
                        default       => 'border-l-outline',
                    };
                @endphp
                <tr class="hover:bg-surface-container/50 transition-colors border-l-4 {{ $roleColor }}">
                    <td class="px-4 py-3 text-on-surface-variant whitespace-nowrap">
                        {{ $log->created_at->format('d M Y') }}<br>
                        <span class="text-xs opacity-70">{{ $log->created_at->format('H:i:s') }}</span>
                    </td>
                    <td class="px-4 py-3 font-medium text-on-surface">
                        {{ $log->user?->name ?? 'System' }}
                        <br><span class="text-xs text-on-surface-variant">{{ $log->user?->role?->label() ?? '' }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $actionColor }}">
                            {{ strtoupper($log->action) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-on-surface font-medium">{{ $log->model_type }}</td>
                    <td class="px-4 py-3 text-on-surface-variant font-mono text-xs">#{{ $log->model_id }}</td>
                    <td class="px-4 py-3 text-center">
                        <button onclick="toggleDetail('detail-{{ $log->id }}')"
                            class="text-on-surface-variant hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[18px] rotate-icon" id="icon-{{ $log->id }}">expand_more</span>
                        </button>
                    </td>
                </tr>
                {{-- Detail Row --}}
                <tr id="detail-{{ $log->id }}" class="detail-row bg-surface-container-lowest">
                    <td colspan="6" class="px-6 py-3">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                            @if($log->old_values)
                            <div>
                                <p class="font-semibold text-error mb-1">Nilai Sebelum:</p>
                                <pre class="bg-surface-container rounded-lg p-3 overflow-x-auto text-on-surface-variant leading-relaxed">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                            @endif
                            @if($log->new_values)
                            <div>
                                <p class="font-semibold text-[#137333] mb-1">Nilai Sesudah:</p>
                                <pre class="bg-surface-container rounded-lg p-3 overflow-x-auto text-on-surface-variant leading-relaxed">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                            @endif
                            @if(!$log->old_values && !$log->new_values)
                            <div class="col-span-2 text-on-surface-variant italic">Tidak ada detail perubahan.</div>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center">
                        <span class="material-symbols-outlined text-outline text-5xl mb-3 block">history</span>
                        <p class="text-on-surface-variant text-sm">Belum ada log aktivitas.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@if($logs->hasPages())
<div class="mt-md">
    {{ $logs->withQueryString()->links() }}
</div>
@endif

<script>
function toggleDetail(id) {
    const row  = document.getElementById(id);
    const icon = document.getElementById('icon-' + id.replace('detail-', ''));
    row.classList.toggle('open');
    icon.classList.toggle('rotated');
}
</script>

</x-dynamic-component>
