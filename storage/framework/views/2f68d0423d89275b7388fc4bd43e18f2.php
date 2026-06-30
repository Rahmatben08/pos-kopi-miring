<div x-data="notificationBell()" x-init="init()" class="relative">
    <a href="<?php echo e($href); ?>" class="p-2 rounded-full hover:bg-surface-variant transition-colors text-on-surface-variant relative inline-flex items-center justify-center">
        <span class="material-symbols-outlined text-[24px]">notifications</span>
        
        <template x-if="unreadCount > 0">
            <span class="absolute top-1 right-1 flex items-center justify-center min-w-[18px] h-[18px] px-1 bg-error text-on-error text-[10px] font-bold rounded-full border-2 border-surface animate-pulse" x-text="unreadCount > 99 ? '99+' : unreadCount"></span>
        </template>
    </a>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('notificationBell', () => ({
        unreadCount: 0,
        pollingInterval: null,
        
        init() {
            this.fetchUnreadCount();
            this.pollingInterval = setInterval(() => {
                this.fetchUnreadCount();
            }, 30000);
        },
        
        async fetchUnreadCount() {
            try {
                const response = await fetch('<?php echo e(route('notifications.unread')); ?>');
                const data = await response.json();
                this.unreadCount = data.count;
            } catch (error) {
                console.error('Error fetching notifications:', error);
            }
        },
        
        destroy() {
            if (this.pollingInterval) clearInterval(this.pollingInterval);
        }
    }));
});
</script>
<?php /**PATH C:\Users\ghali\.gemini\antigravity\scratch\sales_kopi\resources\views/components/navigation/notification-bell.blade.php ENDPATH**/ ?>