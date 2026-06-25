<x-layout.guest title="Reset Password">
    <div class="min-h-screen flex items-center justify-center bg-surface px-margin-mobile md:px-margin-desktop py-lg bg-[#FDF6EC]">
        <div class="bg-surface-container-lowest rounded-xl shadow-ambient w-full max-w-md overflow-hidden relative">
            <div class="h-32 w-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDpNRlwhuxAswNlMRjhx1l4xDYcqH1ZmLknlOHiwmFsIVMZpKe0NkXB8AQ8hRx8mEHBytEIh6Fb2L_TZsdgOAKkXUIWsaMAc5uVpveG0HGtGK4PsyIfA6YcGmkpJi1eCZuLdTMh-f-eAISskN1FAtVJshoSfef_eT_FCwNK67l2caEXXUW_ouu_SH-vnm9_789cXHPhNDIIixiLQfUU6XmtAWy41bPLYSad0Q8XkibiZ7M9qU7qV8pw7d9ETj14qXpwjTWlwRPfjVk')"></div>
            <div class="p-md">
                <div class="mb-lg text-center">
                    <span class="material-symbols-outlined text-brand-gold text-4xl mb-base block">lock_reset</span>
                    <h1 class="font-headline-md text-headline-md text-primary mb-base">Buat Password Baru</h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Silakan masukkan password baru Anda untuk akun Kopi Miring.</p>
                </div>

                <form class="space-y-md" method="POST" action="{{ route('password.store') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div>
                        <input type="hidden" name="email" value="old('email', $request->email)">
                    </div>

                    <div>
                        <label class="block font-label-md text-label-md text-on-surface mb-base" for="password">Password Baru</label>
                        <div class="relative">
                            <input class="w-full bg-transparent border border-outline-variant rounded-lg px-sm py-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors text-on-surface font-body-md placeholder-outline" id="password" name="password" placeholder="Masukkan password baru" type="password" required />
                            <button class="absolute right-sm top-1/2 -translate-y-1/2 text-outline hover:text-primary transition-colors" onclick="togglePassword('password', 'icon1')" type="button">
                                <span class="material-symbols-outlined" id="icon1">visibility</span>
                            </button>
                        </div>
                    </div>

                    <div class="space-y-sm">
                        <div class="flex gap-2 h-2">
                            <div class="flex-1 bg-surface-variant rounded-full transition-colors duration-300" id="strength-1"></div>
                            <div class="flex-1 bg-surface-variant rounded-full transition-colors duration-300" id="strength-2"></div>
                            <div class="flex-1 bg-surface-variant rounded-full transition-colors duration-300" id="strength-3"></div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="font-label-sm text-label-sm text-on-surface-variant" id="strength-text">Kekuatan Password</span>
                        </div>
                    </div>

                    <div class="bg-surface-container rounded-lg p-sm space-y-2">
                        <div class="flex items-center gap-2 text-on-surface-variant" id="req-length">
                            <span class="material-symbols-outlined text-[16px]">radio_button_unchecked</span>
                            <span class="font-body-sm text-body-sm">Minimal 8 karakter</span>
                        </div>
                        <div class="flex items-center gap-2 text-on-surface-variant" id="req-uppercase">
                            <span class="material-symbols-outlined text-[16px]">radio_button_unchecked</span>
                            <span class="font-body-sm text-body-sm">Gunakan huruf besar</span>
                        </div>
                        <div class="flex items-center gap-2 text-on-surface-variant" id="req-number">
                            <span class="material-symbols-outlined text-[16px]">radio_button_unchecked</span>
                            <span class="font-body-sm text-body-sm">Gunakan angka</span>
                        </div>
                    </div>

                    <div>
                        <label class="block font-label-md text-label-md text-on-surface mb-base" for="password_confirmation">Konfirmasi Password Baru</label>
                        <div class="relative">
                            <input class="w-full bg-transparent border border-outline-variant rounded-lg px-sm py-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors text-on-surface font-body-md placeholder-outline" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" type="password" required />
                            <button class="absolute right-sm top-1/2 -translate-y-1/2 text-outline hover:text-primary transition-colors" onclick="togglePassword('password_confirmation', 'icon2')" type="button">
                                <span class="material-symbols-outlined" id="icon2">visibility</span>
                            </button>
                        </div>
                    </div>

                    <button class="w-full bg-brand-gold hover:bg-[#b07823] text-on-primary font-label-md text-label-md py-sm px-md rounded-lg transition-colors flex justify-center items-center gap-2 mt-lg shadow-ambient-hover" type="submit">
                        Simpan Password Baru
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }
    </script>
</x-layout.guest>
