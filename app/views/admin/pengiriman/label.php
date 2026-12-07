<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Label Pengiriman') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { margin: 0; padding: 0; background: white; }
            .no-print { display: none !important; }
            .label-card { box-shadow: none !important; border: 1px solid black !important; }
        }
        @page {
            size: A6 portrait;
            margin: 5mm;
        }
    </style>
</head>
<body class="bg-gray-100 p-4 font-sans text-gray-900">
    <!-- Action Bar -->
    <div class="max-w-md mx-auto mb-4 flex justify-between items-center no-print">
        <a href="<?= APP_URL ?>/admin/pengiriman" class="text-sm text-gray-600 hover:text-gray-900">
            &larr; Kembali ke Daftar Pengiriman
        </a>
        <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 shadow">
            Cetak Label (Print)
        </button>
    </div>

    <!-- Thermal Label Card (A6 / 100x150mm) -->
    <div class="label-card max-w-md mx-auto bg-white border-2 border-gray-900 rounded-lg p-5 shadow-lg">
        <!-- Header: Courier & Barcode -->
        <div class="border-b-2 border-gray-900 pb-3 mb-3 flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-black uppercase tracking-wider"><?= htmlspecialchars($pengiriman->kurir ?? 'JNE') ?></h1>
                <span class="inline-block bg-gray-900 text-white text-xs font-bold px-2 py-0.5 rounded mt-1 uppercase">
                    <?= htmlspecialchars($pengiriman->courier_service ?? 'REG') ?>
                </span>
            </div>
            <div class="text-right">
                <span class="text-xs text-gray-500 block">NOMOR RESI / WAYBILL</span>
                <span class="font-mono font-bold text-lg tracking-wider"><?= htmlspecialchars($pengiriman->no_resi ?? 'WYB-' . $pengiriman->pesanan_id) ?></span>
                <?php if (!empty($pengiriman->biteship_order_id)): ?>
                    <span class="text-[10px] text-gray-400 block font-mono">Biteship: <?= htmlspecialchars($pengiriman->biteship_order_id) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Simulated Barcode Line -->
        <div class="text-center my-3 py-2 bg-gray-50 border border-dashed border-gray-400 rounded">
            <div class="font-mono text-2xl tracking-[0.3em] font-extrabold select-none">||| | | || ||| || ||| | |||</div>
            <div class="text-[11px] font-mono text-gray-600"><?= htmlspecialchars($pengiriman->no_resi ?? $pengiriman->pesanan_id) ?></div>
        </div>

        <!-- Sender & Receiver Grid -->
        <div class="grid grid-cols-2 gap-3 border-b-2 border-gray-900 pb-3 mb-3 text-xs">
            <!-- Pengirim -->
            <div class="border-r border-gray-300 pr-2">
                <p class="font-bold text-gray-500 uppercase tracking-wider text-[10px] mb-1">Pengirim:</p>
                <p class="font-bold text-sm text-gray-900"><?= htmlspecialchars($origin['name'] ?? 'DB STR') ?></p>
                <p class="text-gray-700"><?= htmlspecialchars($origin['phone'] ?? '085758470465') ?></p>
                <p class="text-gray-600 mt-1 leading-snug"><?= htmlspecialchars($origin['address'] ?? '') ?></p>
                <p class="text-gray-600 font-semibold">Kode Pos: <?= htmlspecialchars($origin['postal_code'] ?? '13930') ?></p>
            </div>

            <!-- Penerima -->
            <div class="pl-2">
                <p class="font-bold text-gray-500 uppercase tracking-wider text-[10px] mb-1">Penerima:</p>
                <p class="font-bold text-sm text-gray-900"><?= htmlspecialchars($pengiriman->pelanggan_nama ?? 'Penerima') ?></p>
                <p class="text-gray-700"><?= htmlspecialchars($pengiriman->pelanggan_telepon ?? '-') ?></p>
                <p class="text-gray-800 mt-1 leading-snug font-medium"><?= nl2br(htmlspecialchars($pengiriman->alamat_tujuan ?? '')) ?></p>
            </div>
        </div>

        <!-- Package Details -->
        <div class="border-b-2 border-gray-900 pb-3 mb-3 text-xs">
            <div class="flex justify-between items-center mb-1">
                <span class="font-bold uppercase text-[10px] text-gray-500">Rincian Barang</span>
                <span class="font-bold">Berat: <?= round(($pengiriman->berat_total_gram ?: 250) / 1000, 2) ?> kg</span>
            </div>
            <ul class="divide-y divide-gray-200">
                <?php foreach ($items as $it): ?>
                    <li class="py-1 flex justify-between">
                        <span class="truncate pr-2"><?= htmlspecialchars($it->nama_parfum) ?> (<?= $it->ukuran_ml ?>ml)</span>
                        <span class="font-bold">x<?= $it->jumlah ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Special Instructions / Footer -->
        <div class="flex justify-between items-center text-xs">
            <div class="border-2 border-red-600 text-red-600 px-2 py-1 rounded font-black text-center text-[10px] uppercase tracking-wider">
                FRAGILE / PARFUM KACA<br>JANGAN DIBANTING
            </div>
            <div class="text-right text-[11px] text-gray-500">
                <span>Pesanan #<?= $pengiriman->pesanan_id ?></span><br>
                <span>Tgl: <?= date('d/m/Y') ?></span>
            </div>
        </div>
    </div>
</body>
</html>
