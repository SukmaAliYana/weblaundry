<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Laundry - CH Avenue</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet"/>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #ffffff;
            font-family: 'Inter', sans-serif;
            color: #1a1a2e;
            padding: 30px 35px;
            font-size: 13px;
        }

        /* ── HEADER ── */
        .report-header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 3px double #e5e7eb;
            margin-bottom: 25px;
        }

        .report-header .brand-icon {
            font-size: 38px;
            display: block;
            margin-bottom: 4px;
        }

        .report-header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: #1a1a2e;
            letter-spacing: -0.5px;
        }

        .report-header .brand-sub {
            color: #6b7280;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .report-header .report-title {
            margin-top: 12px;
            font-size: 16px;
            font-weight: 600;
            color: #1a1a2e;
        }

        .report-header .report-period {
            display: inline-block;
            background: #f3f4f6;
            padding: 4px 16px;
            border-radius: 6px;
            font-size: 13px;
            color: #374151;
            margin-top: 6px;
        }
        .report-header .report-period strong {
            color: #1a1a2e;
        }

        /* ── INFO SUMMARY ── */
        .info-summary {
            display: flex;
            justify-content: space-between;
            background: #f9fafb;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
            flex-wrap: wrap;
            gap: 8px;
        }
        .info-summary .info-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #6b7280;
        }
        .info-summary .info-item strong {
            color: #1a1a2e;
            font-weight: 600;
        }
        .info-summary .info-item .badge-total {
            background: #1a1a2e;
            color: #fff;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        /* ── TABLE ── */
        .table-report {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
            font-size: 12.5px;
        }
        .table-report thead th {
            text-align: left;
            padding: 10px 12px;
            background: #f3f4f6;
            border-bottom: 2px solid #d1d5db;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
        }
        .table-report tbody td {
            padding: 9px 12px;
            border-bottom: 1px solid #f3f4f6;
            color: #374151;
        }
        .table-report tbody tr:last-child td {
            border-bottom: none;
        }
        .table-report tbody tr:hover {
            background: #f9fafb;
        }

        .table-report .text-muted {
            color: #9ca3af;
        }
        .table-report .text-primary {
            color: #1a1a2e;
            font-weight: 500;
        }
        .table-report .text-right {
            text-align: right;
        }
        .table-report .text-center {
            text-align: center;
        }

        /* ── BADGE STATUS ── */
        .badge-status {
            display: inline-block;
            padding: 2px 12px;
            border-radius: 12px;
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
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

        /* ── INVOICE CHIP ── */
        .invoice-chip {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            font-weight: 600;
            color: #1a1a2e;
            background: #f3f4f6;
            padding: 2px 10px;
            border-radius: 4px;
            letter-spacing: 0.3px;
            display: inline-block;
        }

        /* ── TOTAL ROW ── */
        .total-row {
            background: #f9fafb !important;
            border-top: 2px solid #d1d5db !important;
        }
        .total-row td {
            padding: 12px 12px !important;
            font-weight: 700 !important;
            color: #1a1a2e !important;
            font-size: 13.5px !important;
        }
        .total-row .price-total {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: #1a1a2e;
        }

        /* ── FOOTER ── */
        .report-footer {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .report-footer .thanks {
            font-style: italic;
            color: #6b7280;
            font-size: 13px;
        }
        .report-footer .thanks-icon {
            font-size: 16px;
        }
        .report-footer .print-info {
            font-size: 11px;
            color: #9ca3af;
        }

        /* ── PRINT STYLES ── */
        @media print {
            body {
                padding: 20px 25px;
                background: #fff !important;
            }
            .table-report thead th {
                background: #e5e7eb !important;
                border-bottom-color: #9ca3af !important;
            }
            .total-row {
                background: #f3f4f6 !important;
            }
            .info-summary {
                background: #f3f4f6 !important;
                border-color: #d1d5db !important;
            }
            .report-header {
                border-bottom-color: #d1d5db !important;
            }
            .report-footer {
                border-top-color: #d1d5db !important;
            }
            .badge-status {
                border: 1px solid #d1d5db !important;
            }
            .badge-status.proses {
                background: #fef3c7 !important;
            }
            .badge-status.dicuci {
                background: #dbeafe !important;
            }
            .badge-status.selesai {
                background: #d1fae5 !important;
            }
            .report-header .report-period {
                background: #f3f4f6 !important;
            }
            .invoice-chip {
                background: #f3f4f6 !important;
            }
            .no-print {
                display: none !important;
            }
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 640px) {
            body {
                padding: 15px;
                font-size: 11px;
            }
            .table-report {
                font-size: 11px;
            }
            .table-report thead th,
            .table-report tbody td {
                padding: 6px 8px;
            }
            .report-header h1 {
                font-size: 18px;
            }
            .info-summary {
                flex-direction: column;
                align-items: flex-start;
            }
            .report-footer {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<?php
// cek apakah sudah login


// koneksi database
include '../koneksi.php';

// menangkap parameter
$dari = isset($_GET['dari']) ? $_GET['dari'] : '';
$sampai = isset($_GET['sampai']) ? $_GET['sampai'] : '';

if ($dari && $sampai):
    // Query dengan perbaikan WHERE clause
    $data = mysqli_query($koneksi, "
        SELECT t.*, p.pelanggan_nama 
        FROM transaksi t
        JOIN pelanggan p ON t.transaksi_pelanggan = p.pelanggan_id
        WHERE DATE(t.transaksi_tgl) BETWEEN '$dari' AND '$sampai'
        ORDER BY t.transaksi_id DESC
    ");
    
    $total_data = mysqli_num_rows($data);
    $total_harga = 0;
    $total_berat = 0;
?>

<!-- Report Header -->
<div class="report-header">
    <span class="brand-icon">🧺</span>
    <h1>LAUNDRY "CH Avenue"</h1>
    <div class="brand-sub">Sistem Informasi Laundry</div>
    <div class="report-title">📋 LAPORAN TRANSAKSI LAUNDRY</div>
    <div class="report-period">
        Periode: <strong><?= date('d F Y', strtotime($dari)) ?></strong> 
        s/d <strong><?= date('d F Y', strtotime($sampai)) ?></strong>
    </div>
</div>

<!-- Info Summary -->
<div class="info-summary">
    <div class="info-item">
        📊 Total Transaksi: <strong><?= $total_data ?></strong> transaksi
    </div>
    <div class="info-item">
        ⚖️ Total Berat: <strong><?= $total_berat ?></strong> Kg
    </div>
    <div class="info-item">
        💰 Total Pendapatan: <strong>Rp <?= number_format($total_harga, 0, ',', '.') ?></strong>
    </div>
    <div class="info-item">
        <span class="badge-total">LAPORAN</span>
    </div>
</div>

<?php if ($total_data > 0): ?>
<!-- Table -->
<table class="table-report">
    <thead>
        <tr>
            <th style="width:4%;">No</th>
            <th style="width:13%;">Invoice</th>
            <th style="width:10%;">Tanggal</th>
            <th style="width:18%;">Pelanggan</th>
            <th style="width:8%;">Berat</th>
            <th style="width:10%;">Tgl. Selesai</th>
            <th style="width:14%;">Harga</th>
            <th style="width:10%;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while ($d = mysqli_fetch_array($data)): 
            $total_harga += $d['transaksi_harga'];
            $total_berat += $d['transaksi_berat'];
        ?>
        <tr>
            <td class="text-muted"><?= $no++ ?></td>
            <td><span class="invoice-chip">INV-<?= str_pad($d['transaksi_id'], 4, '0', STR_PAD_LEFT) ?></span></td>
            <td><?= date('d/m/Y', strtotime($d['transaksi_tgl'])) ?></td>
            <td class="text-primary"><?= htmlspecialchars($d['pelanggan_nama']) ?></td>
            <td><?= $d['transaksi_berat'] ?> Kg</td>
            <td><?= $d['transaksi_tgl_selesai'] ? date('d/m/Y', strtotime($d['transaksi_tgl_selesai'])) : '-' ?></td>
            <td><strong>Rp <?= number_format($d['transaksi_harga'], 0, ',', '.') ?></strong></td>
            <td>
                <?php
                $status = $d['transaksi_status'];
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
        <?php endwhile; ?>
        <!-- Total Row -->
        <tr class="total-row">
            <td colspan="4" style="text-align:right;">
                TOTAL KESELURUHAN
            </td>
            <td><strong><?= $total_berat ?> Kg</strong></td>
            <td></td>
            <td>
                <span class="price-total">Rp <?= number_format($total_harga, 0, ',', '.') ?></span>
            </td>
            <td></td>
        </tr>
    </tbody>
</table>

<!-- Footer -->
<div class="report-footer">
    <div class="thanks">
        <span class="thanks-icon">🙏</span>
        "Terima kasih telah mempercayakan cucian anda pada kami."
    </div>
    <div class="print-info">
        Dicetak pada: <?= date('d F Y, H:i:s') ?>
    </div>
</div>

<?php else: ?>
<!-- Empty State -->
<div style="text-align:center;padding:60px 20px;">
    <div style="font-size:48px;margin-bottom:16px;opacity:0.5;">📭</div>
    <h3 style="color:#1a1a2e;margin-bottom:8px;">Tidak Ada Data</h3>
    <p style="color:#6b7280;">
        Tidak ditemukan transaksi pada periode 
        <strong><?= date('d F Y', strtotime($dari)) ?></strong> 
        s/d <strong><?= date('d F Y', strtotime($sampai)) ?></strong>
    </p>
</div>
<?php endif; ?>

<?php else: ?>
<div style="text-align:center;padding:60px 20px;">
    <div style="font-size:48px;margin-bottom:16px;">⚠️</div>
    <h3 style="color:#1a1a2e;margin-bottom:8px;">Parameter Tidak Valid</h3>
    <p style="color:#6b7280;">Silakan pilih periode laporan terlebih dahulu.</p>
    <br/>
    <a href="laporan.php" style="display:inline-block;padding:10px 24px;background:#1a1a2e;color:#fff;text-decoration:none;border-radius:8px;font-weight:600;">Kembali ke Laporan</a>
</div>
<?php endif; ?>

<script>
// Cetak otomatis setelah halaman siap
window.onload = function() {
    window.print();
}

// Kembali ke halaman laporan setelah print atau cancel
window.onafterprint = function() {
    // Optional: redirect setelah print
    // window.location.href = 'laporan.php';
}
</script>

</body>
</html>