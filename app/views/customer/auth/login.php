<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<div class="flex flex-col w-full">
    <!-- Subtle Atmospheric Gradient Layer -->
    <div class="w-full py-space-md md:py-space-xl px-gutter-mobile sm:px-gutter lg:px-margin flex items-center justify-center relative overflow-hidden">
        <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-secondary/5 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-primary-fixed-dim/20 blur-3xl pointer-events-none"></div>

        <!-- Main Auth Master Card -->
        <div class="w-full max-w-[1040px] bg-surface-container-lowest rounded-xl shadow-[0_8px_32px_rgba(36,32,30,0.06)] overflow-hidden grid grid-cols-1 lg:grid-cols-12 relative z-10">
            <!-- Kolom Kiri: Visual & Atmosfer -->
            <div class="lg:col-span-5 relative bg-surface-container-high flex flex-col justify-between p-space-md sm:p-space-lg min-h-[420px] lg:min-h-[640px] overflow-hidden">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 hover:scale-105" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBbozKUvlTqWuHqn7MgL5NxjiJqJc-bD4pb87z-zr4bu1PuirmRHJr9NpYT6CYYKXOq2oFs5fL6GpbETz5xNNYKaDBPZyAxDCPrejxLf0NjWgEU59SZoHIvQQVLFw2ZeA8MixWZdRmJTw3WYrkJaPxOVlMEDO5aHXmNr8oUbrUbLd9xM_Z5wUb1rIo0HR7uebrWG4GV55Q0R-G42SJtobeG83zrax-zObus403KxNjf_vzY5mNu2MRN1g');"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-tertiary/90 via-tertiary/45 to-tertiary/25"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div class="flex items-center gap-space-xs bg-surface-container-lowest/85 backdrop-blur-md px-3 py-1 rounded-full shadow-sm">
                        <span class="material-symbols-outlined text-secondary text-[15px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                        <span class="font-label-caps text-label-caps uppercase text-on-surface font-semibold tracking-wider">Parfum Store</span>
                    </div>
                </div>
                <div class="relative z-10 my-auto py-space-md">
                    <span class="font-label-caps text-label-caps uppercase tracking-[0.2em] text-secondary-container block mb-space-xs font-semibold">Koleksi & Kurasi</span>
                    <p class="font-display-md text-headline-lg lg:text-display-md text-on-primary font-headline-lg font-serif italic leading-tight">
                        &ldquo;Aroma adalah tanda tangan yang tak terlihat.&rdquo;
                    </p>
                </div>
                <div class="relative z-10 space-y-space-sm">
                    <p class="font-body-sm text-body-sm text-surface-container-low/90 leading-relaxed">
                        Koleksi parfum terbaik dari brand lokal Indonesia. Masuk untuk mulai berbelanja.
                    </p>
                    <div class="pt-space-xs flex items-center gap-2 text-surface-container-lowest/90 font-label-caps text-label-caps uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-secondary-container"></span>
                        <span>100% Parfum Autentik</span>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Auth -->
            <div class="lg:col-span-7 p-space-md sm:p-space-lg lg:p-space-xl flex flex-col justify-between bg-surface-container-lowest">
                <div class="mb-space-md">
                    <div class="flex items-center gap-space-xs mb-1">
                        <div class="w-7 h-7 rounded-full bg-primary-container text-on-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[16px]">local_florist</span>
                        </div>
                        <span class="font-label-caps text-label-caps tracking-[0.25em] text-primary uppercase font-bold">Parfum Store</span>
                    </div>
                    <p class="font-label-sm text-label-sm text-on-surface-variant/80">Reseller Parfum Lokal Terpercaya</p>
                </div>

                <!-- Tab Switcher -->
                <div class="relative mb-space-lg">
                    <div class="flex gap-space-lg" role="tablist">
                        <button aria-controls="pane-login" aria-selected="<?= ($tab ?? 'login') === 'login' ? 'true' : 'false' ?>"
                            class="pb-space-xs relative font-title-editorial text-title-editorial sm:text-headline-sm transition-all <?= ($tab ?? 'login') === 'login' ? 'text-primary font-medium' : 'text-on-surface-variant/70' ?> focus:outline-none"
                            id="tab-btn-login" onclick="switchAuthTab('login')" role="tab" type="button">
                            Masuk (Login)
                            <span class="absolute bottom-0 left-0 right-0 h-[2px] <?= ($tab ?? 'login') === 'login' ? 'bg-primary' : 'bg-transparent' ?> transition-all duration-300" id="tab-line-login"></span>
                        </button>
                        <button aria-controls="pane-register" aria-selected="<?= ($tab ?? 'login') === 'register' ? 'true' : 'false' ?>"
                            class="pb-space-xs relative font-title-editorial text-title-editorial sm:text-headline-sm transition-all <?= ($tab ?? 'login') === 'register' ? 'text-primary font-medium' : 'text-on-surface-variant/70' ?> focus:outline-none"
                            id="tab-btn-register" onclick="switchAuthTab('register')" role="tab" type="button">
                            Daftar Akun Baru
                            <span class="absolute bottom-0 left-0 right-0 h-[2px] <?= ($tab ?? 'login') === 'register' ? 'bg-primary' : 'bg-transparent' ?> transition-all duration-300" id="tab-line-register"></span>
                        </button>
                    </div>
                </div>

                <!-- LOGIN PANE -->
                <div class="space-y-space-md transition-opacity duration-300 <?= ($tab ?? 'login') === 'login' ? '' : 'hidden opacity-0' ?>" id="pane-login">
                    <form class="space-y-space-md" action="<?= APP_URL ?>/login" method="POST">
                        <div class="space-y-1">
                            <label class="block font-label-caps text-label-caps uppercase text-on-surface-variant font-medium tracking-wider" for="login-email">Email</label>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[18px] pointer-events-none">mail</span>
                                <input class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded focus:bg-surface-container-lowest focus:outline-none focus:ring-1 focus:ring-primary transition-all" id="login-email" name="email" placeholder="email@domain.com" required type="email">
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label class="block font-label-caps text-label-caps uppercase text-on-surface-variant font-medium tracking-wider" for="login-password">Kata Sandi</label>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[18px] pointer-events-none">lock</span>
                                <input class="w-full pl-10 pr-11 py-2.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded focus:bg-surface-container-lowest focus:outline-none focus:ring-1 focus:ring-primary transition-all" id="login-password" name="password" placeholder="••••••••••••" required type="password">
                                <button aria-label="Tampilkan password" class="absolute right-3.5 text-on-surface-variant hover:text-primary transition-colors focus:outline-none" onclick="togglePasswordVisibility('login-password', 'login-eye-icon')" type="button">
                                    <span class="material-symbols-outlined text-[18px]" id="login-eye-icon">visibility</span>
                                </button>
                            </div>
                        </div>
                        <button class="w-full py-3 px-space-lg bg-primary-container text-on-primary font-label-md text-label-md uppercase tracking-wider rounded shadow-sm hover:bg-primary active:scale-[0.99] transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer" type="submit">
                            <span>Masuk ke Akun Saya</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>

                        <!-- Divider -->
                        <div class="relative flex items-center justify-center my-3">
                            <div class="border-t border-outline-variant/60 w-full"></div>
                            <span class="bg-surface-container-lowest px-3 text-[11px] font-label-caps uppercase tracking-wider text-on-surface-variant/75 shrink-0">atau lanjutkan dengan</span>
                            <div class="border-t border-outline-variant/60 w-full"></div>
                        </div>

                        <!-- Google Sign-In Button -->
                        <a href="<?= APP_URL ?>/auth/google" class="w-full py-2.5 px-4 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant/90 text-on-surface font-label-md text-label-md rounded shadow-xs transition-all duration-200 flex items-center justify-center gap-3 group active:scale-[0.99] cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                            </svg>
                            <span class="font-medium text-[13px]">Masuk dengan Google</span>
                        </a>
                    </form>
                </div>

                <!-- REGISTER PANE -->
                <div class="space-y-space-md <?= ($tab ?? 'login') === 'register' ? '' : 'hidden opacity-0' ?> transition-opacity duration-300" id="pane-register">
                    <form class="space-y-space-sm" action="<?= APP_URL ?>/register" method="POST">
                        <div class="space-y-1">
                            <label class="block font-label-caps text-label-caps uppercase text-on-surface-variant font-medium tracking-wider" for="reg-name">Nama Lengkap</label>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[18px] pointer-events-none">person</span>
                                <input class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded focus:bg-surface-container-lowest focus:outline-none focus:ring-1 focus:ring-primary transition-all" id="reg-name" name="nama" placeholder="Nama lengkap Anda" required type="text">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                            <div class="space-y-1">
                                <label class="block font-label-caps text-label-caps uppercase text-on-surface-variant font-medium tracking-wider" for="reg-email">Email</label>
                                <div class="relative flex items-center">
                                    <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[18px] pointer-events-none">mail</span>
                                    <input class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded focus:bg-surface-container-lowest focus:outline-none focus:ring-1 focus:ring-primary transition-all" id="reg-email" name="email" placeholder="email@domain.com" required type="email">
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="block font-label-caps text-label-caps uppercase text-on-surface-variant font-medium tracking-wider" for="reg-phone">No. WhatsApp</label>
                                <div class="relative flex items-center">
                                    <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[18px] pointer-events-none">call</span>
                                    <input class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded focus:bg-surface-container-lowest focus:outline-none focus:ring-1 focus:ring-primary transition-all" id="reg-phone" name="no_telepon" placeholder="+62 812-xxxx-xxxx" type="tel">
                                </div>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label class="block font-label-caps text-label-caps uppercase text-on-surface-variant font-medium tracking-wider" for="reg-password">Buat Kata Sandi</label>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[18px] pointer-events-none">shield</span>
                                <input class="w-full pl-10 pr-11 py-2.5 bg-surface-container-low text-on-surface font-body-md text-body-md rounded focus:bg-surface-container-lowest focus:outline-none focus:ring-1 focus:ring-primary transition-all" id="reg-password" name="password" oninput="updatePasswordStrength(this.value)" placeholder="Minimal 8 karakter" required type="password">
                                <button aria-label="Tampilkan password" class="absolute right-3.5 text-on-surface-variant hover:text-primary transition-colors focus:outline-none" onclick="togglePasswordVisibility('reg-password', 'reg-eye-icon')" type="button">
                                    <span class="material-symbols-outlined text-[18px]" id="reg-eye-icon">visibility</span>
                                </button>
                            </div>
                            <div class="pt-1 flex items-center gap-1.5">
                                <div class="flex-1 h-1 bg-surface-container-high rounded-full overflow-hidden"><div class="h-full w-0 transition-all duration-300" id="strength-bar-1"></div></div>
                                <div class="flex-1 h-1 bg-surface-container-high rounded-full overflow-hidden"><div class="h-full w-0 transition-all duration-300" id="strength-bar-2"></div></div>
                                <div class="flex-1 h-1 bg-surface-container-high rounded-full overflow-hidden"><div class="h-full w-0 transition-all duration-300" id="strength-bar-3"></div></div>
                                <span class="font-label-caps text-[10px] text-on-surface-variant/80 pl-1 uppercase tracking-wider" id="strength-label">Kekuatan</span>
                            </div>
                        </div>
                        <button class="w-full mt-2 py-3 px-space-lg bg-primary-container text-on-primary font-label-md text-label-md uppercase tracking-wider rounded shadow-sm hover:bg-primary active:scale-[0.99] transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer" type="submit">
                            <span>Daftar Akun</span>
                            <span class="material-symbols-outlined text-[18px]">verified</span>
                        </button>

                        <!-- Divider -->
                        <div class="relative flex items-center justify-center my-3">
                            <div class="border-t border-outline-variant/60 w-full"></div>
                            <span class="bg-surface-container-lowest px-3 text-[11px] font-label-caps uppercase tracking-wider text-on-surface-variant/75 shrink-0">atau daftar dengan</span>
                            <div class="border-t border-outline-variant/60 w-full"></div>
                        </div>

                        <!-- Google Sign-In Button -->
                        <a href="<?= APP_URL ?>/auth/google" class="w-full py-2.5 px-4 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant/90 text-on-surface font-label-md text-label-md rounded shadow-xs transition-all duration-200 flex items-center justify-center gap-3 group active:scale-[0.99] cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                            </svg>
                            <span class="font-medium text-[13px]">Daftar dengan Google</span>
                        </a>
                    </form>
                </div>

                <!-- Concierge Footer -->
                <div class="pt-space-md mt-space-md border-t border-surface-container-high flex flex-col sm:flex-row items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary text-[16px]">support_agent</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Butuh bantuan?</span>
                    </div>
                    <a class="font-label-sm text-label-sm text-primary font-medium hover:text-primary-container flex items-center gap-1 transition-colors" href="<?= APP_URL ?>/kontak">
                        <span>Hubungi Kami</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchAuthTab(tab) {
    const loginPane = document.getElementById('pane-login');
    const registerPane = document.getElementById('pane-register');
    const btnLogin = document.getElementById('tab-btn-login');
    const btnRegister = document.getElementById('tab-btn-register');
    const lineLogin = document.getElementById('tab-line-login');
    const lineRegister = document.getElementById('tab-line-register');

    if (tab === 'login') {
        registerPane.classList.add('opacity-0');
        setTimeout(() => { registerPane.classList.add('hidden'); loginPane.classList.remove('hidden'); setTimeout(() => loginPane.classList.remove('opacity-0'), 20); }, 150);
        btnLogin.classList.add('text-primary', 'font-medium'); btnLogin.classList.remove('text-on-surface-variant/70');
        btnRegister.classList.remove('text-primary', 'font-medium'); btnRegister.classList.add('text-on-surface-variant/70');
        lineLogin.classList.remove('bg-transparent'); lineLogin.classList.add('bg-primary');
        lineRegister.classList.add('bg-transparent'); lineRegister.classList.remove('bg-primary');
    } else {
        loginPane.classList.add('opacity-0');
        setTimeout(() => { loginPane.classList.add('hidden'); registerPane.classList.remove('hidden'); setTimeout(() => registerPane.classList.remove('opacity-0'), 20); }, 150);
        btnRegister.classList.add('text-primary', 'font-medium'); btnRegister.classList.remove('text-on-surface-variant/70');
        btnLogin.classList.remove('text-primary', 'font-medium'); btnLogin.classList.add('text-on-surface-variant/70');
        lineRegister.classList.remove('bg-transparent'); lineRegister.classList.add('bg-primary');
        lineLogin.classList.add('bg-transparent'); lineLogin.classList.remove('bg-primary');
    }
}

function togglePasswordVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.textContent = input.type === 'password' ? 'visibility' : 'visibility_off';
}

function updatePasswordStrength(val) {
    const b1 = document.getElementById('strength-bar-1');
    const b2 = document.getElementById('strength-bar-2');
    const b3 = document.getElementById('strength-bar-3');
    const lbl = document.getElementById('strength-label');
    if (!val || val.length === 0) { b1.className = b2.className = b3.className = 'h-full w-0 transition-all duration-300'; lbl.textContent = 'Kekuatan'; return; }
    if (val.length < 6) { b1.className = 'h-full w-full bg-error transition-all duration-300'; b2.className = b3.className = 'h-full w-0 transition-all duration-300'; lbl.textContent = 'Lemah'; }
    else if (val.length < 10) { b1.className = b2.className = 'h-full w-full bg-secondary transition-all duration-300'; b3.className = 'h-full w-0 transition-all duration-300'; lbl.textContent = 'Sedang'; }
    else { b1.className = b2.className = b3.className = 'h-full w-full bg-primary-container transition-all duration-300'; lbl.textContent = 'Kuat'; }
}
</script>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
