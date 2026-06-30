<x-layout.admin title="Tambah User">
    <div class="mb-lg">
        <h2 class="font-headline-md text-headline-md text-primary mb-2">Tambah User Baru</h2>
        <p class="font-body-sm text-on-surface-variant">Buat akun untuk karyawan atau admin baru.</p>
    </div>

    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden mb-lg max-w-2xl">
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="mb-4">
                <label for="name" class="block font-label-md text-label-md text-on-surface mb-2">Nama Lengkap</label>
                <input type="text" name="name" id="name" required value="{{ old('name') }}"
                    class="w-full bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                @error('name')
                    <p class="text-error text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="block font-label-md text-label-md text-on-surface mb-2">Email</label>
                <input type="email" name="email" id="email" required value="{{ old('email') }}"
                    class="w-full bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                @error('email')
                    <p class="text-error text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="role" class="block font-label-md text-label-md text-on-surface mb-2">Role / Peran</label>
                <select name="role" id="role" required class="w-full bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                    <option value="">Pilih Role...</option>
                    <option value="super_admin" @selected(old('role') === 'super_admin')>Super Admin</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin Operasional</option>
                    <option value="produksi" @selected(old('role') === 'produksi')>Tim Produksi</option>
                    <option value="manager" @selected(old('role') === 'manager')>Eksekutif Manajer</option>
                    <option value="seller" @selected(old('role') === 'seller')>Seller (Percobaan/Manual)</option>
                </select>
                @error('role')
                    <p class="text-error text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="password" class="block font-label-md text-label-md text-on-surface mb-2">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                    @error('password')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block font-label-md text-label-md text-on-surface mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="w-full bg-transparent border border-outline-variant rounded-lg p-3 text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                </div>
            </div>

            <div class="flex gap-4 justify-end">
                <a href="{{ route('admin.users.index') }}" class="px-6 py-2 rounded-lg font-label-md text-primary border border-primary hover:bg-surface-container-high transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 rounded-lg bg-primary text-on-primary font-label-md hover:bg-primary/90 transition-colors shadow-sm">
                    Simpan User Baru
                </button>
            </div>
        </form>
    </div>
</x-layout.admin>
