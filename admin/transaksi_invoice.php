<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['status'] != 'login') {
    header("Location: ../index.php?pesan=belum_login");
    exit;
}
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
    header("Location: transaksi.php");
    exit;
}

// menampilkan pakaian-pakaian dari transaksi
$pakaian = mysqli_query($koneksi, "SELECT * FROM pakaian WHERE pakaian_transaksi='$id'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Laundry - CH Avenue</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css"/>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0a0a0f;
            font-family: 'Inter', sans-serif;
            color: #e2e8f0;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .invoice-container {
            max-width: 900px;
            margin: 0 auto;
            background: #111120;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 40px 45px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            position: relative;
            overflow: hidden;
        }

        .invoice-container::before {
            content: '🧺';
            position: absolute;
            top: -40px;
            right: -40px;
            font-size: 180px;
            opacity: 0.03;
        }

        /* ── HEADER ── */
        .invoice-header {
            text-align: center;
            padding-bottom: 30px;
            border-bottom: 2px solid rgba(255,255,255,0.06);
            margin-bottom: 30px;
            position: relative;
        }

        .invoice-header .brand-icon {
            font-size: 48px;
            display: block;
            margin-bottom: 8px;
        }

        .invoice-header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .invoice-header .brand-sub {
            color: #64748b;
            font-size: 13px;
            font-weight: 400;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .invoice-header .invoice-badge {
            display: inline-block;
            background: linear-gradient(135deg, rgba(0,212,255,0.12), rgba(123,47,190,0.12));
            border: 1px solid rgba(0,212,255,0.15);
            border-radius: 8px;
            padding: 6px 20px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            color: #00d4ff;
            margin-top: 12px;
            letter-spacing: 0.5px;
        }

        /* ── BUTTON ── */
        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            background: linear-gradient(135deg, #00d4ff, #7b2fbe);
            color: #fff;
            border: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            position: relative;
            z-index: 1;
        }
        .btn-print:hover {
            opacity: 0.88;
            box-shadow: 0 0 30px rgba(0,212,255,0.2);
            color: #fff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            background: transparent;
            color: #64748b;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            position: relative;
            z-index: 1;
        }
        .btn-back:hover {
            background: rgba(255,255,255,0.05);
            color: #e2e8f0;
            text-decoration: none;
        }

        .header-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-bottom: 20px;
        }

        /* ── INFO TABLE ── */
        .info-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .info-table tr td {
            padding: 8px 12px;
            font-size: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }
        .info-table .label-cell {
            color: #64748b;
            font-weight: 500;
            width: 25%;
            letter-spacing: 0.3px;
            font-size: 12px;
            text-transform: uppercase;
        }
        .info-table .value-cell {
            color: #e2e8f0;
            font-weight: 500;
            width: 5%;
            text-align: center;
            color: #64748b;
        }
        .info-table .content-cell {
            color: #e2e8f0;
            font-weight: 400;
        }

        /* ── BADGE STATUS ── */
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-status.proses {
            background: rgba(245,158,11,0.12);
            color: #f59e0b;
            border: 1px solid rgba(245,158,11,0.2);
        }
        .badge-status.dicuci {
            background: rgba(0,212,255,0.1);
            color: #00d4ff;
            border: 1px solid rgba(0,212,255,0.2);
        }
        .badge-status.selesai {
            background: rgba(0,229,160,0.12);
            color: #00e5a0;
            border: 1px solid rgba(0,229,160,0.25);
        }

        /* ── PRICE ── */
        .price-display {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: #00d4ff;
            letter-spacing: -0.3px;
        }

        /* ── ITEMS TABLE ── */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0 30px;
        }
        .items-table thead th {
            text-align: left;
            padding: 12px 16px;
            background: rgba(255,255,255,0.03);
            border-bottom: 2px solid rgba(255,255,255,0.06);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
        }
        .items-table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            color: #94a3b8;
        }
        .items-table tbody tr:hover {
            background: rgba(255,255,255,0.02);
        }
        .items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .items-table .item-name {
            color: #e2e8f0;
            font-weight: 500;
        }
        .items-table .item-qty {
            font-weight: 600;
            color: #e2e8f0;
            text-align: center;
        }
        .items-table .item-total {
            text-align: right;
            font-weight: 600;
            color: #e2e8f0;
        }

        /* ── FOOTER ── */
        .invoice-footer {
            text-align: center;
            padding-top: 30px;
            border-top: 2px solid rgba(255,255,255,0.06);
            margin-top: 10px;
        }
        .invoice-footer .thanks {
            font-size: 15px;
            font-style: italic;
            color: #64748b;
            letter-spacing: 0.3px;
        }
        .invoice-footer .thanks-icon {
            font-size: 20px;
        }

        .total-row {
            background: rgba(0,212,255,0.03);
            border-top: 2px solid rgba(0,212,255,0.1) !important;
        }
        .total-row td {
            padding: 16px 16px !important;
            font-weight: 700 !important;
            color: #e2e8f0 !important;
        }
        .total-row .price-display {
            font-size: 22px;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .invoice-container {
                padding: 20px;
            }
            .info-table .label-cell {
                width: 35%;
            }
            .header-actions {
                flex-direction: column;
            }
            .header-actions .btn-print,
            .header-actions .btn-back {
                width: 100%;
                justify-content: center;
            }
            .invoice-header h1 {
                font-size: 22px;
            }
        }

        /* ── PRINT STYLES ── */
        @media print {
            body {
                background: #fff;
                padding: 20px;
            }
            .invoice-container {
                box-shadow: none;
                border: 1px solid #ddd;
                background: #fff;
            }
            .invoice-container::before {
                display: none;
            }
            .header-actions {
                display: none !important;
            }
            .btn-print, .btn-back {
                display: none !important;
            }
            .invoice-header h1 {
                color: #1a1a2e;
            }
            .invoice-header .brand-sub {
                color: #666;
            }
            .info-table .label-cell {
                color: #666;
            }
            .info-table .content-cell {
                color: #1a1a2e;
            }
            .price-display {
                color: #1a1a2e;
            }
            .items-table .item-name {
                color: #1a1a2e;
            }
            .items-table .item-qty {
                color: #1a1a2e;
            }
            .items-table .item-total {
                color: #1a1a2e;
            }
            .invoice-footer .thanks {
                color: #666;
            }
            .badge-status {
                border: 1px solid #ddd;
            }
            .badge-status.proses {
                background: #fef3c7;
                color: #92400e;
            }
            .badge-status.dicuci {
                background: #dbeafe;
                color: #1e40af;
            }
            .badge-status.selesai {
                background: #d1fae5;
                color: #065f46;
            }
            .items-table thead th {
                background: #f3f4f6;
                color: #666;
            }
            .items-table tbody td {
                border-bottom: 1px solid #e5e7eb;
                color: #1a1a2e;
            }
            .total-row {
                background: #f9fafb;
            }
            .invoice-header .invoice-badge {
                background: #f3f4f6;
                border-color: #ddd;
                color: #1a1a2e;
            }
        }
    </style>
</head>
<body>

<div class="invoice-container">
    <!-- Header Actions -->
    <div class="header-actions">
        <a href="transaksi.php" class="btn-back">← Kembali</a>
        <a href="transaksi_invoice_cetak.php?id=<?= $id ?>" target="_blank" class="btn-print">
            🖨️ Cetak Invoice
        </a>
    </div>

    <!-- Invoice Header -->
    <div class="invoice-header">
        <span class="brand-icon">🧺</span>
        <h1>LAUNDRY "CH Avenue"</h1>
        <div class="brand-sub">Sistem Informasi Laundry</div>
        <div class="invoice-badge">INVOICE-<?= str_pad($t['transaksi_id'], 4, '0', STR_PAD_LEFT) ?></div>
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
    </table>

    <!-- Daftar Cucian -->
    <h4 style="font-family:'Space Grotesk',sans-serif;font-size:16px;font-weight:600;color:#e2e8f0;margin-bottom:16px;">
        📋 Daftar Cucian
    </h4>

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
                    <td class="item-qty"><?= $p['pakaian_jumlah'] ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2" style="text-align:center;color:#64748b;padding:20px;">
                        Tidak ada data cucian
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="2" style="text-align:right;">
                    Total Harga: 
                    <span class="price-display">Rp <?= number_format($t['transaksi_harga'], 0, ',', '.') ?></span>
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- Footer -->
    <div class="invoice-footer">
        <div class="thanks">
            <span class="thanks-icon">🙏</span>
            "Terima kasih telah mempercayakan cucian anda pada kami."
        </div>
        <div style="margin-top:12px;font-size:12px;color:#64748b;">
            Dicetak pada: <?= date('d F Y, H:i') ?>
        </div>
    </div>
</div>

<script>
// Cetak otomatis jika ada parameter print
<?php if (isset($_GET['print']) && $_GET['print'] == 'true'): ?>
window.print();
<?php endif; ?>
</script>

</body>
</html>