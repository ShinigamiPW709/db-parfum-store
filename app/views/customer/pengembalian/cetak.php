<?php
$siteName = \App\Core\Setting::get('site_name', 'DBStoreParfum');
$storeAddress = \App\Core\Setting::get('alamat', 'Jl. Radio Dalam Raya No. 45, Kebayoran Baru, Jakarta Selatan 12140');
$storeWa = \App\Core\Setting::get('whatsapp', '+62 857-5847-0465');
$storeEmail = \App\Core\Setting::get('email', 'support@dbstoreparfum.com');
$siteLogo = \App\Core\Setting::url('logo_url');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #0f172a; }
        @media print {
            body { background-color: #ffffff; padding: 0; }
            .no-print { display: none !important; }
            .print-page { border: none !important; box-shadow: none !important; padding: 0 !important; max-width: 100% !important; }
            @page { size: A4; margin: 12mm; }
        }
    </style>
</head>
<body class="p-4 sm:p-8">

    <!-- Screen Navigation Bar (Hidden during Print) -->
    <div class="no-print max-w-4xl mx-auto mb-6 flex flex-wrap items-center justify-between gap-4 p-4 bg-white rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center gap-2">
            <a href="<?= APP_URL ?>/pengembalian/detail/<?= $pengembalian->pengembalian_id ?>" class="text-slate-600 hover:text-slate-900 text-sm font-medium flex items-center gap-1">
                &larr; Kembali ke Detail Retur
            </a>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-sm font-semibold flex items-center gap-2 shadow-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Struk / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Printable Paper / Struk -->
    <div class="print-page max-w-4xl mx-auto bg-white p-8 sm:p-10 rounded-2xl shadow-sm border border-slate-200">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b-2 border-slate-800 gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 uppercase"><?= htmlspecialchars($siteName) ?></h1>
                <p class="text-xs text-slate-500 font-medium tracking-wide uppercase mt-0.5">Label & Surat Jalan Pengembalian Produk</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="inline-block px-3 py-1 bg-slate-100 text-slate-800 font-mono text-sm font-bold rounded border border-slate-300">
                    #RET-<?= str_pad($pengembalian->pengembalian_id, 5, '0', STR_PAD_LEFT) ?>
                </span>
                <p class="text-xs text-slate-500 mt-1">Pesanan: <strong>#<?= $pengembalian->pesanan_id ?></strong></p>
                <p class="text-xs text-slate-400">Dicetak: <?= date('d M Y, H:i') ?></p>
            </div>
        </div>

        <!-- Sender and Receiver Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 my-6">
            <!-- PENGIRIM (Pelanggan) -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50">
                <span class="text-[11px] font-bold text-slate-500 tracking-wider uppercase block mb-2">PENGIRIM (PELANGGAN)</span>
                <p class="font-bold text-slate-900 text-base"><?= htmlspecialchars($pengembalian->pelanggan_nama) ?></p>
                <p class="text-xs text-slate-600 mt-1">Telp: <?= htmlspecialchars($pengembalian->no_telepon ?? '-') ?></p>
                <p class="text-xs text-slate-600">Email: <?= htmlspecialchars($pengembalian->email) ?></p>
                <p class="text-xs text-slate-500 mt-2 italic">Status: Disetujui untuk dikirimkan kembali ke toko</p>
            </div>

            <!-- PENERIMA (DBStoreParfum) -->
            <div class="p-4 rounded-xl border-2 border-slate-800 bg-white shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-bold text-slate-800 tracking-wider uppercase">PENERIMA (TUJUAN RETUR)</span>
                    <span class="text-[10px] bg-slate-900 text-white px-2 py-0.5 rounded font-semibold uppercase">Returns Hub</span>
                </div>
                <p class="font-bold text-slate-900 text-base"><?= htmlspecialchars($siteName) ?> Service Center</p>
                <p class="text-xs text-slate-700 mt-1 leading-relaxed"><?= htmlspecialchars($storeAddress) ?></p>
                <div class="mt-2 pt-2 border-t border-slate-200 text-xs text-slate-700">
                    <p>WhatsApp CS: <strong><?= htmlspecialchars($storeWa) ?></strong></p>
                </div>
            </div>
        </div>

        <!-- Rincian Produk yang Dikembalikan -->
        <div class="mb-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Daftar Produk yang Dikembalikan</h3>
            <table class="w-full text-left text-xs border border-slate-200 rounded-lg overflow-hidden">
                <thead class="bg-slate-100 text-slate-700 font-semibold uppercase">
                    <tr>
                        <th class="p-3 border-b border-slate-200 w-12 text-center">No</th>
                        <th class="p-3 border-b border-slate-200">Produk Parfum</th>
                        <th class="p-3 border-b border-slate-200 w-24">Varian</th>
                        <th class="p-3 border-b border-slate-200 w-20 text-center">Jumlah</th>
                        <th class="p-3 border-b border-slate-200 text-right w-28">Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-slate-800">
                    <?php $no = 1; foreach ($items as $item): ?>
                    <tr>
                        <td class="p-3 text-center text-slate-500 font-mono"><?= $no++ ?></td>
                        <td class="p-3">
                            <span class="font-semibold text-slate-900"><?= htmlspecialchars($item->nama_parfum) ?></span>
                            <span class="block text-[11px] text-slate-500"><?= htmlspecialchars($item->brand ?? '') ?></span>
                        </td>
                        <td class="p-3 text-slate-600"><?= htmlspecialchars($item->ukuran_ml) ?> ml</td>
                        <td class="p-3 text-center font-medium"><?= $item->jumlah ?> botol</td>
                        <td class="p-3 text-right font-medium">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Alasan & Catatan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 text-xs">
            <div class="p-3.5 rounded-lg border border-slate-200 bg-slate-50">
                <span class="font-bold text-slate-700 uppercase tracking-wider block mb-1">Alasan Pengembalian</span>
                <p class="text-slate-800 leading-relaxed"><?= nl2br(htmlspecialchars($pengembalian->alasan)) ?></p>
            </div>
            <div class="p-3.5 rounded-lg border border-slate-200 bg-slate-50">
                <span class="font-bold text-slate-700 uppercase tracking-wider block mb-1">Instruksi Toko</span>
                <p class="text-slate-800 leading-relaxed">
                    <?= !empty($pengembalian->catatan_admin) ? nl2br(htmlspecialchars($pengembalian->catatan_admin)) : 'Kirimkan produk dalam kondisi aman dan terlindung dengan bubble wrap.' ?>
                </p>
            </div>
        </div>

        <!-- Checklist Pengemasan -->
        <div class="p-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/70 mb-8 text-xs text-slate-700">
            <span class="font-bold text-slate-900 uppercase tracking-wider block mb-2">Panduan Pengemasan Paket Retur:</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <div class="flex items-center gap-2">
                    <input type="checkbox" checked disabled class="accent-slate-900">
                    <span>Lapisi botol parfum dengan bubble wrap minimal 3 lapis</span>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" checked disabled class="accent-slate-900">
                    <span>Gunakan kotak/kardus kokoh agar tidak pecah di kurir</span>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" checked disabled class="accent-slate-900">
                    <span>Tempelkan struk ini di bagian luar kardus paket Anda</span>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" checked disabled class="accent-slate-900">
                    <span>Kirimkan foto nomor resi ke WhatsApp Admin Toko</span>
                </div>
            </div>
        </div>

        <!-- Signature Footer -->
        <div class="grid grid-cols-2 gap-8 pt-4 border-t border-slate-200 text-xs text-center text-slate-600">
            <div>
                <p class="mb-14">Pengirim (Pelanggan),</p>
                <p class="font-semibold text-slate-900 border-t border-slate-300 pt-1 inline-block min-w-[140px]">
                    <?= htmlspecialchars($pengembalian->pelanggan_nama) ?>
                </p>
            </div>
            <div>
                <p class="mb-14">Penerima (Gudang DBStoreParfum),</p>
                <p class="font-semibold text-slate-900 border-t border-slate-300 pt-1 inline-block min-w-[140px]">
                    Tim Quality Control
                </p>
            </div>
        </div>

    </div>

</body>
</html>
