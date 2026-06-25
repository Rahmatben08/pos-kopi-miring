<x-layout.admin title="Batch Produksi">
    <main class="flex-1 p-margin-mobile md:p-margin-desktop min-h-screen flex flex-col gap-lg bg-background">
        <div class="max-w-3xl mx-auto w-full bg-white border border-outline-variant rounded-2xl shadow-level-1 p-md md:p-lg">
            <h2 class="font-headline-sm text-headline-sm text-primary mb-md pb-sm border-b border-outline-variant">Form Registrasi Batch Roasting</h2>
            
            <form action="{{ route('admin.production.store') }}" method="POST" class="flex flex-col gap-md" id="batchForm">
                @csrf
                {{-- Grid fields --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    {{-- Kode Batch --}}
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Kode Batch</label>
                        <input type="text" value="PRD-{{ now()->format('Ymd') }}-{{ str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT) }}" disabled class="w-full bg-surface-container-low border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm text-on-surface-variant font-mono cursor-not-allowed"/>
                    </div>
                    
                    {{-- Tanggal Sangrai --}}
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Tanggal Sangrai</label>
                        <input type="date" name="roasting_date" value="{{ now()->format('Y-m-d') }}" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary" required/>
                    </div>
                </div>

                {{-- Nama Produk --}}
                <div>
                    <label class="block text-label-sm font-label-md text-primary mb-2">Nama Produk / Jenis Kopi</label>
                    <select name="product_id" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer" required>
                        <option value="">Pilih produk...</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    {{-- Berat Green Bean --}}
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Berat Green Bean (Bahan Baku) (kg)</label>
                        <input type="number" name="green_bean_weight" min="1" max="500" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary" required/>
                    </div>
                    
                    {{-- Estimasi Target Output --}}
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Estimasi Roasted Output (Target) (kg)</label>
                        <input type="number" name="estimated_output" min="1" max="500" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary" required/>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    {{-- Profil Roast --}}
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Profil Roasting</label>
                        <select name="roast_profile" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer" required>
                            <option value="">Pilih profil...</option>
                            <option value="espresso">Espresso Roast</option>
                            <option value="medium">Medium Roast</option>
                            <option value="light">Light Roast</option>
                            <option value="dark">Dark Roast</option>
                        </select>
                    </div>
                    
                    {{-- Operator Roaster --}}
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Operator Roaster</label>
                        <input type="text" name="operator" value="{{ auth()->user()->name }}" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary" required/>
                    </div>
                </div>

                {{-- Catatan Tambahan --}}
                <div>
                    <label class="block text-label-sm font-label-md text-primary mb-2">Catatan / Parameter Tambahan</label>
                    <textarea name="notes" rows="3" placeholder="Suhu awal roasting 200°C, estimasi durasi sangrai 12-15 menit..." class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary"></textarea>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-sm border-t border-outline-variant pt-md mt-sm">
                    <a href="{{ route('admin.dashboard') }}" class="px-md py-sm border border-outline rounded-lg text-primary hover:bg-surface-container-low font-label-md text-label-md transition-colors">Batal</a>
                    <button type="submit" class="px-md py-sm bg-primary text-on-primary rounded-lg hover:bg-opacity-90 font-label-md text-label-md shadow-sm transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined">rocket_launch</span>
                        Mulai Roasting Batch
                    </button>
                </div>
            </form>
        </div>
    </main>
</x-layout.admin>
