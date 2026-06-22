<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice - <?= $tr['id']; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-color: #2b8b8b;
            --secondary-color: #76c7c0;
            --dark-color: #334155;
            --light-bg: #f8fafc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: #e2e8f0;
            margin: 0;
            padding: 40px 20px;
            color: var(--dark-color);
        }

        .invoice-wrapper {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 50px;
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        /* Watermark di tengah latar belakang */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 7rem;
            font-weight: 900;
            color: rgba(43, 139, 139, 0.03);
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
            text-transform: uppercase;
            letter-spacing: 4px;
        }

        /* Header Area */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 25px;
        }

        .brand h1 {
            margin: 0 0 5px 0;
            color: var(--primary-color);
            letter-spacing: 0.5px;
            font-size: 32px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .brand p {
            margin: 5px 0;
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .invoice-label {
            text-align: right;
        }

        .invoice-label h2 {
            margin: 0;
            font-size: 36px;
            font-weight: 900;
            color: #cbd5e1;
            line-height: 1;
            letter-spacing: 1px;
        }

        .invoice-id {
            background: var(--primary-color);
            color: white;
            padding: 6px 16px;
            border-radius: 6px;
            display: inline-block;
            margin-top: 12px;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        /* Container Data Profil Pelanggan & Paket */
        .details-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
        }

        .detail-box h4 {
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 8px;
            margin-top: 0;
            margin-bottom: 15px;
            text-transform: uppercase;
            font-size: 13px;
            font-weight: 700;
            color: var(--primary-color);
            letter-spacing: 0.5px;
        }

        .info-row {
            display: flex;
            margin-bottom: 10px;
            font-size: 15px;
            align-items: center;
        }

        .info-row i {
            width: 25px;
            color: var(--secondary-color);
            font-size: 16px;
        }

        .info-row span.label {
            width: 110px;
            font-weight: 600;
            color: #64748b;
        }
        
        .info-row span.value {
            color: var(--dark-color);
            font-weight: 600;
        }

        /* Tabel Rincian Data Cucian */
        .table-section {
            position: relative;
            z-index: 1;
            margin-bottom: 35px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: var(--light-bg);
            color: #475569;
            text-align: left;
            padding: 16px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }

        tbody td {
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 15px;
            color: var(--dark-color);
        }

        /* Rincian Nota Total Pembayaran */
        .summary-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }

        .summary-box {
            width: 320px;
            background: var(--light-bg);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }

        .summary-row.grand-total {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 2px dashed #cbd5e1;
            font-weight: 800;
            font-size: 19px;
            color: var(--primary-color);
        }

        /* Status Badge Lunas / Belum */
        .badge {
            padding: 5px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
        }

        .bg-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .bg-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* Kaki Dokumen */
        .footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 25px;
            border-top: 1px dashed #e2e8f0;
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .footer b { color: var(--primary-color); }

        /* ==========================================
           PENGATURAN KHUSUS CETAK POTRAIT A4
           ========================================== */
        @media print {
            /* Kunci paksa ke posisi tegak (Portrait) ukuran A4 */
            @page {
                size: A4 portrait;
                margin: 15mm;
            }

            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
                color: #000000 !important;
            }

            .invoice-wrapper {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 10px 0 !important;
            }

            .no-print {
                display: none !important;
            }

            /* Paksa browser mencetak warna latar belakang komponen */
            thead th {
                background: #f8fafc !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .summary-box {
                background: #f8fafc !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .badge {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .watermark {
                color: rgba(43, 139, 139, 0.04) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="invoice-wrapper">
    <div class="watermark">MAJU LAUNDRY</div>

    <div class="header">
        <div class="brand">
            <h1>Maju Laundry</h1>
            <p><i class="bi bi-geo-alt-fill"></i> Jl. Ahmad Yani, Palangkaraya</p>
            <p><i class="bi bi-telephone-fill"></i> 0812-3456-7890</p>
        </div>
        <div class="invoice-label">
            <h2>INVOICE</h2>
            <div class="invoice-id">#<?= $tr['id']; ?></div>
            <p style="margin-top:10px; font-size:14px; color: #64748b; font-weight: 600;"><i class="bi bi-calendar3 me-1"></i> <?= date('d F Y'); ?></p>
        </div>
    </div>

    <div class="details-container">
        <div class="detail-box">
            <h4><i class="bi bi-person-circle me-2"></i> Pelanggan</h4>
            <div class="info-row">
                <i class="bi bi-person"></i>
                <span class="label">Nama</span>
                <span class="value">: <?= $tr['nama']; ?></span>
            </div>
            <div class="info-row">
                <i class="bi bi-info-circle"></i>
                <span class="label">Status Nota</span>
                <span>: 
                    <span class="badge <?= ($tr['status_bayar']=='Lunas') ? 'bg-success' : 'bg-danger'; ?>">
                        <?= $tr['status_bayar']; ?>
                    </span>
                </span>
            </div>
        </div>
        <div class="detail-box">
            <h4><i class="bi bi-box-seam me-2"></i> Detail Pesanan</h4>
            <div class="info-row">
                <i class="bi bi-gear-wide-connected"></i>
                <span class="label">Jenis Paket</span>
                <span class="value">: <?= $tr['layanan']; ?></span>
            </div>
            <div class="info-row">
                <i class="bi bi-wallet2"></i>
                <span class="label">Pembayaran</span>
                <span class="value">: <?= ($tr['metode_bayar'] ?? 'Tunai'); ?></span>
            </div>
        </div>
    </div>

    <div class="table-section">
        <table>
            <thead>
                <tr>
                    <th>Deskripsi Layanan</th>
                    <th style="text-align: center;">Berat</th>
                    <th style="text-align: right;">Harga/Kg</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <b style="color: var(--primary-color);"><?= $tr['layanan']; ?></b><br>
                        <small style="color:#64748b; font-weight: 500;">Status Pengerjaan: <?= $tr['status']; ?></small>
                    </td>
                    <td style="text-align: center; font-weight: 600;"><?= $tr['berat']; ?> kg</td>
                    <td style="text-align: right; font-weight: 500;">Rp <?= number_format($tr['harga_perkg'],0,',','.'); ?></td>
                    <td style="text-align: right; font-weight: 700; color: var(--primary-color);">Rp <?= number_format($tr['total_harga'],0,',','.'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="summary-wrapper">
        <div class="summary-box">
            <div class="summary-row">
                <span>Subtotal Pakaian</span>
                <span style="font-weight: 600; color: var(--dark-color);">Rp <?= number_format($tr['total_harga'],0,',','.'); ?></span>
            </div>
            <div class="summary-row">
                <span>Pajak Toko (0%)</span>
                <span style="font-weight: 600; color: var(--dark-color);">Rp 0</span>
            </div>
            <div class="summary-row grand-total">
                <span>TOTAL AKHIR</span>
                <span>Rp <?= number_format($tr['total_harga'],0,',','.'); ?></span>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih telah mempercayakan pakaian Anda kepada kami!</p>
        <p><b>Maju Laundry</b> - <i>"Malasmu, Sumber Rezeki Ku"</i></p>
        <small style="font-weight: 600; color: #94a3b8;"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Harap bawa struk invoice resmi ini saat pengambilan pakaian Anda.</small>
    </div>
</div>

<div style="text-align:center; margin-top: 30px;" class="no-print">
    <button onclick="window.print()" style="padding: 12px 26px; background: #2b8b8b; color: white; border: none; border-radius: 50px; cursor: pointer; font-weight: 700; box-shadow: 0 4px 15px rgba(43, 139, 139, 0.25); transition: 0.2s;">
        <i class="bi bi-printer-fill me-1"></i> Cetak Struk Sekarang
    </button>
</div>

</body>
</html>