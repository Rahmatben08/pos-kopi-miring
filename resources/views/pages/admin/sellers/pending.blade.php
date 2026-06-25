<x-layout.admin title="Pendaftaran Seller">
    <style>
        .shadow-ambient { box-shadow: 0px 4px 20px rgba(61, 28, 2, 0.06); }
        .shadow-ambient-hover { box-shadow: 0px 8px 30px rgba(61, 28, 2, 0.12); }
    </style>

    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-lg gap-4">
        <div>
            <h2 class="font-headline-md text-headline-md text-primary-container mb-2">Pendaftaran Seller Baru</h2>
            <p class="font-body-md text-on-surface-variant">{{ $sellers->total() }} Menunggu Review</p>
        </div>
        <div class="flex border-b border-outline-variant/30">
            <button class="px-4 py-2 font-label-md text-label-md text-accent border-b-2 border-accent">Menunggu Review ({{ $sellers->total() }})</button>
            <a href="{{ route('admin.sellers.pending') }}" class="px-4 py-2 font-label-md text-label-md text-on-surface-variant hover:text-primary-container transition-colors">Semua Seller</a>
        </div>
    </div>

    {{-- Pending Cards Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-md">
        @forelse ($sellers as $seller)
            <div class="bg-surface-container-lowest rounded-xl p-md shadow-ambient hover:shadow-ambient-hover transition-shadow duration-300 border border-surface-variant flex flex-col">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-primary-container text-[20px]">{{ $seller->sellerProfile->store_name ?? $seller->name }}</h3>
                        <p class="font-body-sm text-on-surface-variant">{{ $seller->name }}</p>
                    </div>
                    <span class="bg-surface-container px-3 py-1 rounded-full font-label-sm text-label-sm text-secondary">Baru</span>
                </div>
                <div class="space-y-2 mb-4 flex-1">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[18px]">location_on</span>
                        <span class="font-body-sm text-body-sm">{{ $seller->sellerProfile->city ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[18px]">mail</span>
                        <span class="font-body-sm text-body-sm">{{ $seller->email }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                        <span class="font-body-sm text-body-sm">{{ $seller->created_at->format('d M Y') }}</span>
                    </div>
                </div>
                <div class="flex gap-3 mt-4 pt-4 border-t border-surface-variant">
                    <form action="{{ route('admin.sellers.approve', $seller) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2.5 bg-success/10 border border-success text-success rounded-lg font-label-sm hover:bg-success hover:text-white transition-colors flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            Setujui
                        </button>
                    </form>
                    <form action="{{ route('admin.sellers.reject', $seller) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2.5 bg-error/10 border border-error text-error rounded-lg font-label-sm hover:bg-error hover:text-white transition-colors flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">cancel</span>
                            Tolak
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <span class="material-symbols-outlined text-outline text-5xl mb-4 block">storefront</span>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada pendaftaran seller baru.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-lg">
        {{ $sellers->links() }}
    </div>
</x-layout.admin>
