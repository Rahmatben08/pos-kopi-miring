<x-layout.admin title="Notifikasi">
    <div class="space-y-sm">
        @forelse ($notifications as $notification)
            <x-card padding="md" :class="!$notification->is_read ? 'border-brand-accent/30 bg-brand-accent/5' : ''">
                <div class="flex items-start gap-sm">
                    <div class="w-10 h-10 rounded-lg {{ $notification->is_read ? 'bg-surface-container' : 'bg-brand-accent/10' }} flex items-center justify-center flex-shrink-0">
                        <x-icon name="notifications" class="text-[20px]" :filled="!$notification->is_read" />
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <p class="font-label-md text-label-md">{{ $notification->title }}</p>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $notification->message }}</p>
                    </div>
                </div>
            </x-card>
        @empty
            <x-card padding="lg" class="text-center">
                <span class="material-symbols-outlined text-[48px] text-outline mb-sm" style="font-variation-settings: 'FILL' 0;">notifications_off</span>
                <p class="font-body-md text-body-md text-on-surface-variant">Tidak ada notifikasi.</p>
            </x-card>
        @endforelse
    </div>

    <div class="mt-md">
        {{ $notifications->links() }}
    </div>
</x-layout.admin>
