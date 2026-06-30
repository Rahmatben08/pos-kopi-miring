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
                        <input type="date" name="production_date" value="{{ now()->format('Y-m-d') }}" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary" required/>
                    </div>
                </div>

                <div x-data="{
                    items: [{ variant_id: '', quantity: 1 }],
                    addItem() { this.items.push({ variant_id: '', quantity: 1 }); },
                    removeItem(index) { if(this.items.length > 1) this.items.splice(index, 1); }
                }">
                    <div class="flex justify-between items-center mb-sm">
                        <label class="block text-label-sm font-label-md text-primary">Varian Produk & Estimasi Output (Kemasan)</label>
                        <button type="button" @click="addItem" class="text-sm text-primary font-medium flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">add</span> Tambah Item
                        </button>
                    </div>
                    
                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-sm mb-sm p-3 bg-surface-container-low rounded-lg border border-outline-variant/30 relative">
                            <div class="md:col-span-7">
                                <select x-bind:name="`items[${index}][variant_id]`" x-model="item.variant_id" class="w-full bg-white border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer" required>
                                    <option value="">Pilih varian...</option>
                                    @foreach($products as $product)
                                        <optgroup label="{{ $product->name }}">
                                            @foreach($product->variants as $variant)
                                                <option value="{{ $variant->id }}">{{ $product->name }} - {{ $variant->weight_grams }}g</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-4">
                                <input type="number" x-bind:name="`items[${index}][quantity]`" x-model="item.quantity" min="1" placeholder="Estimasi kemasan" class="w-full bg-white border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary" required/>
                            </div>
                            <div class="md:col-span-1 flex items-center justify-end">
                                <button type="button" @click="removeItem(index)" class="p-1 text-error hover:bg-error-container rounded transition-colors" x-show="items.length > 1">
                                    <span class="material-symbols-outlined text-lg">close</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-md mt-6">
                    {{-- Berat Green Bean --}}
                    <div>
                        <label class="block text-label-sm font-label-md text-primary mb-2">Berat Green Bean Total (Bahan Baku) (kg)</label>
                        <input type="number" name="green_bean_weight" min="1" max="500" class="w-full bg-transparent border border-outline-variant rounded-lg py-2 px-3 text-body-sm font-body-sm focus:border-primary focus:ring-1 focus:ring-primary" required/>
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
