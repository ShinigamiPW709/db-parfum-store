<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin - Parfum Store' ?></title>
    <?php if ($adminFavicon = \App\Core\Setting::url('favicon_url')): ?>
        <link rel="icon" href="<?= htmlspecialchars($adminFavicon) ?>">
    <?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-100 min-h-screen">
    <div class="flex">
        <?php require VIEW_PATH . '/admin/partials/sidebar.php'; ?>

        <div class="flex-1 ml-64 overflow-x-hidden max-w-[calc(100vw-16rem)]">
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center sticky top-0 z-40">
                <h1 class="text-lg font-semibold text-slate-800"><?= $title ?? 'Dashboard' ?></h1>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-500">
                        <span class="font-medium text-slate-700"><?= App\Core\Auth::admin()->nama ?? 'Admin' ?></span>
                        <span class="inline-block ml-1 px-2 py-0.5 bg-slate-100 text-slate-600 text-xs font-medium rounded"><?= App\Core\Auth::admin()->role ?? '' ?></span>
                    </span>
                    <a href="<?= APP_URL ?>/admin/logout" class="text-sm text-red-600 hover:text-red-700 font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">logout</span>Logout
                    </a>
                </div>
            </header>

            <?php if (App\Core\Session::hasFlash('success')): ?>
                <div class="mx-6 mt-4"><div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">check_circle</span><?= App\Core\Session::getFlash('success') ?></div></div>
            <?php endif; ?>
            <?php if (App\Core\Session::hasFlash('error')): ?>
                <div class="mx-6 mt-4"><div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">error</span><?= App\Core\Session::getFlash('error') ?></div></div>
            <?php endif; ?>

            <div class="p-6">
