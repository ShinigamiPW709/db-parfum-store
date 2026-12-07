<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Cetak Laporan Keuangan - DBStoreParfum') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .print-container { border: none !important; box-shadow: none !important; margin: 0 !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 text-slate-800">

    <!-- Action Bar (Hidden on print) -->
    <div class="no-print max-w-4xl mx-auto mb-6 px-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl shadow-md transition-all flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
            <button onclick="window.close()" class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 text-xs font-medium rounded-xl hover:bg-slate-50 transition-colors shadow-sm cursor-pointer">
                Tutup Jendela
            </button>
        </div>
        <p class="text-xs text-slate-500">Tips: Pilih <em>"Save as PDF"</em> di jendela printer untuk menyimpan sebagai file PDF.</p>
    </div>

    <!-- Printable Sheet -->
    <div class="print-container max-w-4xl mx-auto bg-white p-8 sm:p-12 rounded-2xl shadow-sm border border-slate-200">
        <!-- Header Kop Toko -->
        <div class="border-b-2 border-slate-900 pb-6 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight uppercase"><?= htmlspecialchars(\App\Core\Setting::get('site_name', 'DBStoreParfum')) ?></h1>
                <p class="text-xs text-slate-500 mt-0.5"><?= htmlspecialchars(\App\Core\Setting::get('alamat', 'Jl. Tambak No. 123, Jakarta')) ?></p>
                <p class="text-xs text-slate-500">WhatsApp: <?= htmlspecialchars(\App\Core\Setting::get('whatsapp', '+62 857-5847-0465')) ?> | Email: <?= htmlspecialchars(\App\Core\Setting::get('email', 'dbparfum@gmail.com')) ?></p>
            </div>
            <div class="text-left sm:text-right">
                <span class="inline-block px-3 py-1 bg-slate-900 text-white text-xs font-bold uppercase tracking-wider rounded-md">
                    Laporan Keuangan
                </span>
                <p class="text-xs text-slate-500 mt-2">
                    <strong>Periode:</strong> 
                    <?php if (!empty($dari) && !empty($sampai)): ?>
                        <?= date('d M Y', strtotime($dari)) ?> - <?= date('d M Y', strtotime($sampai)) ?>
                    <?php else: ?>
                        Semua Waktu
                    <?php endif; ?>
                </p>
                <p class="text-[11px] text-slate-400">Dicetak: <?= date('d F Y, H:i') ?> WIB</p>
            </div>
        </div>

        <!-- Ringkasan Keuangan -->
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                <p class="text-[11px] font-semibold text-slate-500 uppercase">Total Pendapatan</p>
                <p class="text-xl font-bold text-slate-900 mt-1">Rp <?= number_format($summary->total_pendapatan ?? 0, 0, ',', '.') ?></p>
            </div>
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                <p class="text-[11px] font-semibold text-slate-500 uppercase">Total Pesanan Selesai</p>
                <p class="text-xl font-bold text-slate-900 mt-1"><?= number_format($summary->jumlah_pesanan ?? 0, 0, ',', '.') ?> Transaksi</p>
            </div>
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                <p class="text-[11px] font-semibold text-slate-500 uppercase">Rata-rata Nilai Pesanan</p>
                <p class="text-xl font-bold text-slate-900 mt-1">Rp <?= number_format($summary->rata_rata ?? 0, 0, ',', '.') ?></p>
            </div>
        </div>

        <!-- Breakdown Pembayaran Singkat -->
        <?php if (!empty($breakdownMetode)): ?>
            <div class="mb-6 p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                <p class="font-bold text-slate-800 uppercase tracking-wider text-[11px] mb-2">Rincian Per Metode Pembayaran:</p>
                <div class="flex flex-wrap gap-6">
                    <?php foreach ($breakdownMetode as $bm): ?>
                        <div>
                            <span class="text-slate-500 uppercase"><?= htmlspecialchars(str_replace('_', ' ', $bm->metode)) ?>:</span>
                            <span class="font-bold text-slate-800 ml-1">Rp <?= number_format($bm->total, 0, ',', '.') ?></span>
                            <span class="text-slate-400 text-[11px]">(<?= $bm->count ?>x)</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Tabel Transaksi Lengkap -->
        <div class="mb-8 overflow-hidden rounded-xl border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                <thead class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="px-4 py-3 text-center w-10">No</th>
                        <th class="px-4 py-3">ID Pesanan</th>
                        <th class="px-4 py-3">Tanggal Pesan</th>
                        <th class="px-4 py-3">Nama Pelanggan</th>
                        <th class="px-4 py-3">Kontak / WA</th>
                        <th class="px-4 py-3">Metode Bayar</th>
                        <th class="px-4 py-3 text-right">Total Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-400">
                                Tidak ada data pesanan pada periode ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $i => $ord): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-2.5 text-center text-slate-400 font-mono"><?= $i + 1 ?></td>
                                <td class="px-4 py-2.5 font-bold font-mono">#<?= htmlspecialchars($ord->pesanan_id) ?></td>
                                <td class="px-4 py-2.5 text-slate-600 whitespace-nowrap"><?= date('d/m/Y H:i', strtotime($ord->tanggal_pesan)) ?></td>
                                <td class="px-4 py-2.5 font-medium text-slate-800"><?= htmlspecialchars($ord->pelanggan_nama ?? 'Pelanggan') ?></td>
                                <td class="px-4 py-2.5 text-slate-500"><?= htmlspecialchars($ord->pelanggan_telepon ?? '-') ?></td>
                                <td class="px-4 py-2.5 uppercase font-medium text-slate-700"><?= htmlspecialchars(str_replace('_', ' ', $ord->metode ?? 'qris')) ?></td>
                                <td class="px-4 py-2.5 text-right font-bold text-slate-900 whitespace-nowrap">
                                    Rp <?= number_format($ord->total_harga, 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <!-- Baris Total Bawah -->
                        <tr class="bg-slate-100 font-bold text-slate-900 border-t-2 border-slate-300">
                            <td colspan="6" class="px-4 py-3 text-right uppercase tracking-wider text-[11px]">Total Seluruh Pendapatan:</td>
                            <td class="px-4 py-3 text-right font-mono text-sm">
                                Rp <?= number_format($summary->total_pendapatan ?? 0, 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Footer / Lembar Pengesahan -->
        <div class="mt-12 pt-6 border-t border-slate-200 flex justify-between items-end text-xs text-slate-500">
            <div>
                <p>Dokumen ini dicetak otomatis oleh sistem DBStoreParfum.</p>
                <p class="text-[10px] text-slate-400">ID Dokumen: RPT-<?= date('Ymd') ?>-<?= strtoupper(substr(md5(uniqid()), 0, 6)) ?></p>
            </div>
            <div class="text-center w-48">
                <p class="mb-14">Mengetahui,<br><strong class="text-slate-800">Administrator Toko</strong></p>
                <div class="border-b border-slate-400 w-full mb-1"></div>
                <p class="text-[11px] font-semibold text-slate-800"><?= htmlspecialchars(\App\Core\Auth::admin()->nama ?? 'Super Administrator') ?></p>
            </div>
        </div>
    </div>

</body>
</html>
