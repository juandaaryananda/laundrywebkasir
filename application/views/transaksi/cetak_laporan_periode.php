<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Laporan Pendapatan Laundry</title>
    <style>
        body { font-family: sans-serif; color: #333; line-height: 1.4; padding: 20px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .header { border-bottom: 3px double #2b8b8b; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #1e6363; }
        .header p { margin: 5px 0 0 0; font-size: 14px; color: #666; }
        .meta-info { margin-bottom: 20px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { border: 1px solid #ccc; padding: 10px; font-size: 12px; }
        table th { background-color: #f2f2f2; text-transform: uppercase; font-weight: bold; }
        .total-row { background-color: #eaf4f4; font-weight: bold; }
        @media print {
            .btn-print { display: none; }
            body { padding: 0; }
        }
        .btn-print {
            background-color: #2b8b8b; color: white; border: none; padding: 8px 16px;
            font-weight: bold; border-radius: 4px; cursor: pointer; text-decoration: none;
            float: right; margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <button class="btn-print" onclick="window.print();">Cetak Laporan / Simpan PDF</button>

    <div class="header text-center">
        <h2>MAJU LAUNDRY PALANGKARAYA</h2>
        <p>Laporan Rekapitulasi Pendapatan & Transaksi Laundry Selesai</p>
    </div>

    <div class="meta-info">
        <strong>Periode Laporan:</strong> <?= date('d M Y', strtotime($tgl_mulai)); ?> s/d <?= date('d M Y', strtotime($tgl_sampai)); ?><br>
        <strong>Waktu Cetak:</strong> <?= date('d F Y H:i:s'); ?>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>ID Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Layanan Paket</th>
                <th>Berat Muatan</th>
                <th>Metode Bayar</th>
                <th>Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($laporan)): ?>
                <tr>
                    <td colspan="7" class="text-center" style="color: #888; padding: 30px;">Tidak ada rekapitulasi data transaksi selesai pada rentang periode tanggal ini.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach($laporan as $l): ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td class="text-center">#TRX-<?= $l['id']; ?></td>
                    <td><?= $l['nama']; ?></td>
                    <td class="text-center"><?= $l['layanan']; ?></td>
                    <td class="text-center"><?= $l['berat']; ?> kg</td>
                    <td class="text-center"><?= !empty($l['metode_bayar']) ? $l['metode_bayar'] : 'Tunai'; ?></td>
                    <td class="text-right">Rp <?= number_format($l['total_harga'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="6" class="text-right">TOTAL OMSET PENDAPATAN PERIODE:</td>
                    <td class="text-right" style="color: #1e6363; font-size: 13px;">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>