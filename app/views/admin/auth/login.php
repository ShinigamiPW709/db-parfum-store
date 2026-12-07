<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login Admin' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center font-[Inter]">
    <div class="w-full max-w-md">
        <?php if (App\Core\Session::hasFlash('error')): ?>
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">error</span>
                <?= App\Core\Session::getFlash('error') ?>
            </div>
        <?php endif; ?>
        <?php if (App\Core\Session::hasFlash('success')): ?>
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                <?= App\Core\Session::getFlash('success') ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-8">
            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-slate-900 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-white text-[28px]">admin_panel_settings</span>
                </div>
                <h1 class="text-xl font-bold text-slate-900">Admin Panel</h1>
                <p class="text-sm text-slate-500 mt-1">Parfum Store - Management System</p>
            </div>

            <form action="<?= APP_URL ?>/admin/login" method="POST" class="space-y-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5" for="username">Username</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-[20px]">person</span>
                        <input class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition-all" id="username" name="username" placeholder="Masukkan username" required type="text">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5" for="password">Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-[20px]">lock</span>
                        <input class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition-all" id="password" name="password" placeholder="••••••••" required type="password">
                    </div>
                </div>
                <button class="w-full py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-lg hover:bg-slate-800 active:scale-[0.99] transition-all flex items-center justify-center gap-2" type="submit">
                    <span>Masuk</span>
                    <span class="material-symbols-outlined text-[18px]">login</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-200 text-center">
                <a href="<?= APP_URL ?>/" class="text-sm text-slate-500 hover:text-slate-900 transition-colors">← Kembali ke halaman utama</a>
            </div>
        </div>
    </div>
</body>
</html>
