<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Laundry - CH Avenue</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet"/>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f5f5;
            font-family: 'Inter', sans-serif;
            color: #1a1a2e;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .invoice-wrapper {
            max-width: 800px;
            width: 100%;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            padding: 45px 50px;
            position: relative;
        }

        /* Watermark */
        .invoice-wrapper::before {
            content: '🧺';
            position: absolute;
            bottom: 40px;
            right: 40px;
            font-size: 140px;
            opacity: 0.04;
            transform: rotate(-10deg);
        }

        /* ── HEADER ── */
        .invoice-header {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 3px double #e5e7eb;
            margin-bottom: 25px;
        }

        .invoice-header .brand-icon {
            font-size: 42px;
            display: block;
            margin-bottom: 6px;
        }

        .invoice-header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: #1a1a2e;
            letter-spacing: -0.5px;
        }

        .invoice-header .brand-sub {
            color: #6b7280;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .invoice-header .invoice-number {
            display: inline-block;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 5px 18px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            font-weight: 600;
            color: #1a1a2e;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }

        /* ── INFO TABLE ── */
        .info-table {
            width: 100%;
            margin-bottom: 25px;
            border-collapse: collapse;
        }
        .info-table tr td {
            padding: 7px 10px;
            font-size: 13.5px;
            border-bottom: 1px solid #f3f4f6;
        }
        .info-table .label-cell {
            color: #6b7280;
            font-weight: 500;
            width: 25%;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .info-table .value-cell {
            width: 3%;
            text-align: center;
            color: #9ca3af;
        }
        .info-table .content-cell {
            color: #1a1a2e;
            font-weight: 500;
        }

        /* ── BADGE STATUS ── */
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-status.proses {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #f59e0b;
        }
        .badge-status.dicuci {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #3b82f6;
        }
        .badge-status.selesai {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }

        /* ── PRICE ── */
        .price-display {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: #1a1a2e;
            letter-spacing: -0.3px;
        }

        /* ── ITEMS TABLE ── */
        .items-section {
            margin: 20px 0 25px;
        }

        .items-section .section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 16px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .items-table thead th {
            text-align: left;
            padding: 10px 14px;
            background: #f9fafb;
            border-bottom: 2px solid #e5e7eb;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
        }
        .items-table tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #f3f4f6;
            color: #374151;
            font-size: 13.5px;
        }
        .items-table tbody tr:last-child td {
            border-bottom: none;
        }
        .items-table .item-name {
            font-weight: 500;
            color: #1a1a2e;
        }
        .items-table .item-qty {
            text-align: center;
            font-weight: 600;
            color: #1a1a2e;
        }

        /* ── TOTAL ROW ── */
        .total-row {
            background: #f9fafb;
            border-top: 2px solid #e5e7eb !important;
        }
        .total-row td {
            padding: 14px 14px !important;
            font-weight: 700 !important;
            color: #1a1a2e !important;
            font-size: 15px !important;
        }
        .total-row .price-display {
            font-size: 20px;
            color: #1a1a2e;
        }

        /* ── FOOTER ── */
        .invoice-footer {
            text-align: center;
            padding-top: 25px;
            border-top: 3px double #e5e7eb;
            margin-top: 10px;
        }
        .invoice-footer .thanks {
            font-size: 14px;
            font-style: italic;
            color: #6b7280;
        }
        .invoice-footer .thanks-icon {
            font-size: 18px;
        }
        .invoice-footer .print-info {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 8px;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 640px) {
            .invoice-wrapper {
                padding: 25px 20px;
            }
            .info-table .label-cell {
                width: 35%;
            }
            .invoice-header h1 {
                font-size: 20px;
            }
            .items-table thead th,
            .items-table tbody td {
                padding: 8px 10px;
                font-size: 12px;
            }
            .price-display {
                font-size: 16px;
            }
        }

        /* ── PRINT STYLES ── */
        @media print {
            body {
                background: #ffffff !important;
                padding: 20px !important;
                display: block !important;
            }
            .invoice-wrapper {
                box-shadow: none !important;
                border: none !important;
                padding: 20px 30px !important;
                border-radius: 0 !important;
                max-width: 100% !important;
            }
            .invoice-wrapper::before {
                display: none !important;
            }
            .invoice-header {
                border-bottom-color: #d1d5db !important;
            }
            .invoice-footer {
                border-top-color: #d1d5db !important;
            }
            .items-table thead th {
                background: #f3f4f6 !important;
                border-bottom-color: #d1d5db !important;
            }
            .total-row {
                background: #f3f4f6 !important;
                border-top-color: #d1d5db !important;
            }
            .badge-status {
                border: 1px solid #d1d5db !important;
            }
            .badge-status.proses {
                background: #fef3c7 !important;
                color: #92400e !important;
            }
            .badge-status.dicuci {
                background: #dbeafe !important;
                color: #1e40af !important;
            }
            .badge-status.selesai {
                background: #d1fae5 !important;
                color: #065f46 !important;
            }
            .info-table tr td {
                border-bottom-color: #e5e7eb !important;
            }
            .invoice-header .invoice-number {
                background: #f3f4f6 !important;
                border-color: #d1d5db !important;
            }
        }

        /* ── PRINT BUTTON ── */
        .btn-print-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 999;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: linear-gradient(135deg, #1a1a2e, #2d2d44);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }
        .btn-print-float:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.4);
        }

        @media print {
            .btn-print-float {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<?php
// cek apakah sudah login


// koneksi database
include '../koneksi.php';

// menangkap id yang dikirim melalui url
$id = $_GET['id'];

// mengambil data transaksi
$transaksi = mysqli_query($koneksi, "
    SELECT t.*, p.pelanggan_nama, p.pelanggan_hp, p.pelanggan_alamat 
    FROM transaksi t
    JOIN pelanggan p ON t.transaksi_pelanggan = p.pelanggan_id
    WHERE t.transaksi_id = '$id'
");

$t = mysqli_fetch_array($transaksi);

// Jika data tidak ditemukan
if (!$t) {
    echo "<div style='text-align:center;padding:50px;'>
            <h2>Data transaksi tidak ditemukan</h2>
            <a href='transaksi.php'>Kembali ke daftar transaksi</a>
          </div>";
    exit;
}

// menampilkan pakaian-pakaian dari transaksi
$pakaian = mysqli_query($koneksi, "SELECT * FROM pakaian WHERE pakaian_transaksi='$id'");
?>

<!-- Tombol Cetak -->
<button class="btn-print-float" onclick="window.print()">
    🖨️ Cetak Invoice
</button>

<div class="invoice-wrapper">
    <!-- Header -->
    <div class="invoice-header">
        <span class="brand-icon">🧺</span>
        <h1>LAUNDRY "CH Avenue"</h1>
        <div class="brand-sub">Sistem Informasi Laundry</div>
        <div class="invoice-number">INVOICE-<?= str_pad($t['transaksi_id'], 4, '0', STR_PAD_LEFT) ?></div>
    </div>

    <!-- Info Table -->
    <table class="info-table">
        <tr>
            <td class="label-cell">Tanggal Laundry</td>
            <td class="value-cell">:</td>
            <td class="content-cell"><?= date('d F Y', strtotime($t['transaksi_tgl'])) ?></td>
        </tr>
        <tr>
            <td class="label-cell">Nama Pelanggan</td>
            <td class="value-cell">:</td>
            <td class="content-cell"><?= htmlspecialchars($t['pelanggan_nama']) ?></td>
        </tr>
        <tr>
            <td class="label-cell">No. HP</td>
            <td class="value-cell">:</td>
            <td class="content-cell"><?= htmlspecialchars($t['pelanggan_hp']) ?></td>
        </tr>
        <tr>
            <td class="label-cell">Alamat</td>
            <td class="value-cell">:</td>
            <td class="content-cell"><?= htmlspecialchars($t['pelanggan_alamat']) ?></td>
        </tr>
        <tr>
            <td class="label-cell">Berat Cucian</td>
            <td class="value-cell">:</td>
            <td class="content-cell"><?= $t['transaksi_berat'] ?> Kg</td>
        </tr>
        <tr>
            <td class="label-cell">Tanggal Selesai</td>
            <td class="value-cell">:</td>
            <td class="content-cell"><?= date('d F Y', strtotime($t['transaksi_tgl_selesai'])) ?></td>
        </tr>
        <tr>
            <td class="label-cell">Status</td>
            <td class="value-cell">:</td>
            <td class="content-cell">
                <?php
                $status = $t['transaksi_status'];
                if ($status == 0) {
                    echo '<span class="badge-status proses">⏳ Proses</span>';
                } elseif ($status == 1) {
                    echo '<span class="badge-status dicuci">🔄 Dicuci</span>';
                } elseif ($status == 2) {
                    echo '<span class="badge-status selesai">✅ Selesai</span>';
                }
                ?>
            </td>
        </tr>
        <tr>
            <td class="label-cell">Total Harga</td>
            <td class="value-cell">:</td>
            <td class="content-cell">
                <span class="price-display">Rp <?= number_format($t['transaksi_harga'], 0, ',', '.') ?></span>
            </td>
        </tr>
    </table>

    <!-- Daftar Cucian -->
    <div class="items-section">
        <div class="section-title">📋 Daftar Cucian</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Jenis Pakaian</th>
                    <th style="text-align:center;width:15%;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($pakaian) > 0): ?>
                    <?php while ($p = mysqli_fetch_array($pakaian)): ?>
                    <tr>
                        <td class="item-name"><?= htmlspecialchars($p['pakaian_jenis']) ?></td>
                        <td class="item-qty"><?= $p['pakaian_jumlah'] ?> pcs</td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2" style="text-align:center;color:#9ca3af;padding:16px;">
                            Tidak ada data cucian
                        </td>
                    </tr>
                <?php endif; ?>
                <tr class="total-row">
                    <td colspan="2" style="text-align:right;">
                        <span style="font-size:14px;font-weight:600;color:#6b7280;">Total:</span>
                        <span class="price-display" style="font-size:20px;margin-left:10px;">
                            Rp <?= number_format($t['transaksi_harga'], 0, ',', '.') ?>
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <div class="invoice-footer">
        <div class="thanks">
            <span class="thanks-icon">🙏</span>
            "Terima kasih telah mempercayakan cucian anda pada kami."
        </div>
        <div class="print-info">
            Dicetak pada: <?= date('d F Y, H:i:s') ?>
        </div>
    </div>
</div>

<script>
// Cetak otomatis jika ada parameter print
<?php if (isset($_GET['auto_print']) && $_GET['auto_print'] == 'true'): ?>
window.onload = function() {
    window.print();
}
<?php endif; ?>
</script>

</body>
</html>