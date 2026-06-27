<?php
include '../koneksi.php';
?>
<?php include 'header.php'; ?>

<style>
/* ── FILTER SECTION ── */
.filter-section {
  display: flex;
  align-items: flex-end;
  gap: 16px;
  flex-wrap: wrap;
  padding: 4px 0;
}

.filter-group {
  flex: 1;
  min-width: 180px;
}

.filter-group label {
  display: block;
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: var(--text-muted);
  margin-bottom: 4px;
}

.filter-group input[type="date"] {
  width: 100%;
  padding: 10px 14px;
  background: var(--bg-base);
  border: 1px solid var(--border);
  border-radius: 9px;
  color: var(--text-primary);
  font-size: 14px;
  font-family: 'Inter', sans-serif;
  transition: border-color 0.2s, box-shadow 0.2s;
  outline: none;
}
.filter-group input[type="date"]:focus {
  border-color: var(--accent-cyan);
  box-shadow: 0 0 0 3px rgba(0,212,255,0.1);
}
.filter-group input[type="date"]::-webkit-calendar-picker-indicator {
  filter: invert(0.7);
}

.btn-filter {
  background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
  color: #fff;
  border: none;
  padding: 10px 28px;
  border-radius: 9px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  white-space: nowrap;
}
.btn-filter:hover {
  opacity: 0.88;
  box-shadow: var(--glow-cyan);
  color: #fff;
  transform: translateY(-1px);
}

.btn-filter-reset {
  background: transparent;
  color: var(--text-dim);
  border: 1px solid var(--border);
  padding: 9px 20px;
  border-radius: 9px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.18s;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
}
.btn-filter-reset:hover {
  background: var(--bg-hover);
  color: var(--text-primary);
  border-color: rgba(255,255,255,0.12);
  text-decoration: none;
}

.filter-actions {
  display: flex;
  gap: 10px;
  align-items: center;
  padding-bottom: 4px;
}

/* ── REPORT HEADER ── */
.report-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 16px;
  flex-wrap: wrap;
  gap: 12px;
}
.report-title {
  font-family: 'Space Grotesk', sans-serif;
  font-size: 16px;
  font-weight: 600;
  color: var(--text-primary);
}
.report-sub {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 2px;
}
.report-period {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(0,212,255,0.08);
  border: 1px solid rgba(0,212,255,0.1);
  padding: 4px 14px;
  border-radius: 20px;
  font-size: 12px;
  color: var(--accent-cyan);
}
.report-period strong {
  color: var(--text-primary);
}

/* ── REPORT BUTTONS ── */
.btn-print {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 18px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s;
  border: 1px solid transparent;
}
.btn-print:hover {
  transform: translateY(-1px);
  text-decoration: none;
}
.btn-print-pdf {
  background: rgba(239,68,68,0.1);
  color: #f87171;
  border-color: rgba(239,68,68,0.15);
}
.btn-print-pdf:hover {
  background: rgba(239,68,68,0.2);
  color: #fca5a5;
  box-shadow: 0 0 20px rgba(239,68,68,0.1);
}
.btn-print-excel {
  background: rgba(16,185,129,0.1);
  color: #34d399;
  border-color: rgba(16,185,129,0.15);
}
.btn-print-excel:hover {
  background: rgba(16,185,129,0.2);
  color: #6ee7b7;
  box-shadow: 0 0 20px rgba(16,185,129,0.1);
}

.report-actions {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

/* ── EMPTY STATE ── */
.empty-state {
  text-align: center;
  padding: 60px 24px;
  color: var(--text-muted);
}
.empty-state .empty-icon {
  font-size: 48px;
  margin-bottom: 16px;
  opacity: 0.5;
}
.empty-state .empty-title {
  font-size: 18px;
  font-weight: 600;
  color: var(--text-primary);
  margin-bottom: 8px;
}
.empty-state .empty-text {
  font-size: 14px;
  color: var(--text-muted);
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
  .filter-section {
    flex-direction: column;
    align-items: stretch;
  }
  .filter-group {
    min-width: auto;
  }
  .filter-actions {
    flex-direction: column;
    align-items: stretch;
  }
  .filter-actions .btn-filter,
  .filter-actions .btn-filter-reset {
    width: 100%;
    justify-content: center;
  }
  .report-header {
    flex-direction: column;
    align-items: flex-start;
  }
  .report-actions {
    width: 100%;
  }
  .report-actions .btn-print {
    flex: 1;
    justify-content: center;
  }
}

/* ── BADGES STATUS - DIPERBAIKI AGAR MUAT ── */
.badge-selesai,
.badge-dicuci,
.badge-proses {
  display: inline-flex;
  align-items: center;
  gap: 3px;
  padding: 2px 8px;
  border-radius: 20px;
  font-size: 9px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.3px;
  white-space: nowrap;
  max-width: 100%;
}

.badge-selesai {
  background: rgba(0,229,160,0.12);
  color: var(--accent-green);
  border: 1px solid rgba(0,229,160,0.25);
}

.badge-dicuci {
  background: rgba(0,212,255,0.1);
  color: var(--accent-cyan);
  border: 1px solid rgba(0,212,255,0.2);
}

.badge-proses {
  background: rgba(245,158,11,0.1);
  color: var(--accent-amber);
  border: 1px solid rgba(245,158,11,0.2);
}

/* ── SKELETON CUSTOM ── */
.skeleton-table-wrapper {
  margin-top: 4px;
}
.skeleton-table-wrapper .skeleton-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 16px;
}
.skeleton-table-wrapper .skeleton-header .skeleton-title {
  height: 20px;
  width: 200px;
  border-radius: 4px;
}
.skeleton-table-wrapper .skeleton-header .skeleton-sub {
  height: 14px;
  width: 150px;
  border-radius: 4px;
  margin-top: 4px;
}
.skeleton-table-wrapper .skeleton-header .skeleton-actions {
  display: flex;
  gap: 8px;
}
.skeleton-table-wrapper .skeleton-header .skeleton-actions .skeleton-btn {
  height: 36px;
  width: 100px;
  border-radius: 8px;
}
.skeleton-table-wrapper .skeleton-header .skeleton-actions .skeleton-btn-small {
  height: 36px;
  width: 80px;
  border-radius: 8px;
}
</style>

<div class="dark-card">
  <div class="section-header" style="margin-bottom:20px;">
    <div>
      <div class="section-title tooltip-trigger">
        📊 Filter Laporan
        <span class="tooltip-content gradient">Pilih rentang tanggal untuk melihat laporan</span>
      </div>
      <div class="section-sub">Pilih rentang tanggal untuk melihat laporan transaksi</div>
    </div>
  </div>

  <form action="laporan.php" method="get">
    <div class="filter-section">
      <div class="filter-group">
        <label>📅 Dari Tanggal</label>
        <input type="date" name="tgl_dari" value="<?= isset($_GET['tgl_dari']) ? $_GET['tgl_dari'] : '' ?>">
      </div>
      <div class="filter-group">
        <label>📅 Sampai Tanggal</label>
        <input type="date" name="tgl_sampai" value="<?= isset($_GET['tgl_sampai']) ? $_GET['tgl_sampai'] : '' ?>">
      </div>
      <div class="filter-actions">
        <button type="submit" class="btn-filter tooltip-trigger">
          🔍 Tampilkan
          <span class="tooltip-content">Tampilkan laporan berdasarkan periode</span>
        </button>
        <a href="laporan.php" class="btn-filter-reset tooltip-trigger">
          ↺ Reset
          <span class="tooltip-content">Reset filter tanggal</span>
        </a>
      </div>
    </div>
  </form>
</div>

<?php if (isset($_GET['tgl_dari']) && isset($_GET['tgl_sampai']) && $_GET['tgl_dari'] && $_GET['tgl_sampai']): 
  $dari = $_GET['tgl_dari'];
  $sampai = $_GET['tgl_sampai'];
  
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

<!-- ============================================================
     SKELETON LOADING - LAPORAN
     ============================================================ -->
<div class="dark-card" style="margin-top:20px; display:none;" id="skeletonLaporan">
  <div class="skeleton-table-wrapper">
    <div class="skeleton-header">
      <div>
        <div class="skeleton-title skeleton"></div>
        <div class="skeleton-sub skeleton"></div>
      </div>
      <div class="skeleton-actions">
        <div class="skeleton-btn skeleton"></div>
        <div class="skeleton-btn-small skeleton"></div>
      </div>
    </div>
    <?php for ($i = 0; $i < 5; $i++): ?>
    <div class="skeleton-table-row">
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
    </div>
    <?php endfor; ?>
  </div>
</div>

<!-- ============================================================
     KONTEN ASLI - Disembunyikan dulu, akan ditampilkan oleh JS
     ============================================================ -->
<div id="contentLaporan" style="display:none;">
  <div class="dark-card" style="margin-top:20px;">
    <div class="report-header">
      <div>
        <div class="report-title tooltip-trigger">
          📋 Data Laporan Laundry
          <span class="tooltip-content gradient">Data transaksi pada periode yang dipilih</span>
        </div>
        <div class="report-sub">
          <span class="report-period">
            📅 <strong><?= date('d/m/Y', strtotime($dari)) ?></strong> 
            sampai <strong><?= date('d/m/Y', strtotime($sampai)) ?></strong>
            &nbsp;|&nbsp; Total: <?= $total_data ?> transaksi
          </span>
        </div>
      </div>
      <?php if ($total_data > 0): ?>
      <div class="report-actions">
        <a target="_blank" href="cetak_print.php?dari=<?= $dari ?>&sampai=<?= $sampai ?>" 
           class="btn-print btn-print-excel tooltip-trigger">
          🖨️ Cetak
          <span class="tooltip-content">Cetak laporan ke printer</span>
        </a>
        <a target="_blank" href="cetak_pdf.php?dari=<?= $dari ?>&sampai=<?= $sampai ?>" 
           class="btn-print btn-print-pdf tooltip-trigger">
          📄 PDF
          <span class="tooltip-content">Export laporan ke PDF</span>
        </a>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($total_data > 0): ?>
    <div class="table-responsive-custom">
      <table class="dark-table">
        <thead>
          <tr>
            <th style="width:4%;">#</th>
            <th style="width:12%;">Invoice</th>
            <th style="width:10%;">Tanggal</th>
            <th style="width:18%;">Pelanggan</th>
            <th style="width:8%;">Berat</th>
            <th style="width:10%;">Tgl. Selesai</th>
            <th style="width:13%;">Harga</th>
            <th style="width:10%;">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($d = mysqli_fetch_array($data)): 
            $total_harga += $d['transaksi_harga'];
            $total_berat += $d['transaksi_berat'];
          ?>
          <tr>
            <td style="color: var(--text-muted); font-size:13px;"><?= $no++ ?></td>
            <td>
              <span class="invoice-chip">INV-<?= str_pad($d['transaksi_id'], 4, '0', STR_PAD_LEFT) ?></span>
            </td>
            <td style="color: var(--text-dim); font-size:13px;">
              <?= date('d/m/Y', strtotime($d['transaksi_tgl'])) ?>
            </td>
            <td style="font-weight:500; color: var(--text-primary);">
              <?= htmlspecialchars($d['pelanggan_nama']) ?>
            </td>
            <td style="color: var(--text-dim);">
              <?= $d['transaksi_berat'] ?> kg
            </td>
            <td style="color: var(--text-dim); font-size:13px;">
              <?= $d['transaksi_tgl_selesai'] ? date('d/m/Y', strtotime($d['transaksi_tgl_selesai'])) : '-' ?>
            </td>
            <td>
              <span class="price-text">Rp <?= number_format($d['transaksi_harga'], 0, ',', '.') ?></span>
            </td>
            <td>
              <?php
              $status = $d['transaksi_status'];
              if ($status == 0) {
                  echo '<span class="badge-proses">⏳ Proses</span>';
              } elseif ($status == 1) {
                  echo '<span class="badge-dicuci">🔄 Cuci</span>'; // Dipersingkat
              } elseif ($status == 2) {
                  echo '<span class="badge-selesai">✅ Selesai</span>';
              }
              ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
        <tfoot>
          <tr style="background: rgba(0,212,255,0.05); border-top: 2px solid var(--border);">
            <td colspan="4" style="font-weight:600; color: var(--text-primary); text-align:right;">
              TOTAL
            </td>
            <td style="font-weight:600; color: var(--text-primary);">
              <?= $total_berat ?> kg
            </td>
            <td colspan="2" style="font-weight:700; color: var(--accent-cyan); font-size:15px;">
              Rp <?= number_format($total_harga, 0, ',', '.') ?>
            </td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Footer summary -->
    <div style="margin-top:16px;padding-top:12px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
      <span style="font-size:12px;color:var(--text-muted);">
        Menampilkan <?= $total_data ?> data transaksi
      </span>
      <span style="font-size:12px;color:var(--text-muted);">
        Total Berat: <strong style="color:var(--text-primary);"><?= $total_berat ?> Kg</strong>
        &nbsp;|&nbsp;
        Total Pendapatan: <strong style="color:var(--accent-cyan);">Rp <?= number_format($total_harga, 0, ',', '.') ?></strong>
      </span>
    </div>

    <?php else: ?>
    <!-- Empty State -->
    <div class="empty-state">
      <div class="empty-icon">📭</div>
      <div class="empty-title">Tidak Ada Data</div>
      <div class="empty-text">
        Tidak ditemukan transaksi pada periode 
        <strong style="color:var(--text-primary);"><?= date('d/m/Y', strtotime($dari)) ?></strong> 
        sampai 
        <strong style="color:var(--text-primary);"><?= date('d/m/Y', strtotime($sampai)) ?></strong>
      </div>
      <br/>
      <a href="laporan.php" class="btn-filter-reset tooltip-trigger" style="display:inline-flex;">
        ↺ Kembali ke Filter
        <span class="tooltip-content">Kembali ke halaman filter</span>
      </a>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- JavaScript untuk Skeleton Loading -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const skeleton = document.getElementById('skeletonLaporan');
    const content = document.getElementById('contentLaporan');
    
    if (skeleton && content) {
        // Tampilkan skeleton
        skeleton.style.display = 'block';
        content.style.display = 'none';
        
        // Tampilkan konten setelah skeleton selesai
        setTimeout(function() {
            skeleton.style.display = 'none';
            content.style.display = 'block';
            
            // Animasi fade in untuk konten
            content.style.opacity = '0';
            content.style.transition = 'opacity 0.4s ease';
            setTimeout(function() {
                content.style.opacity = '1';
            }, 50);
        }, 600);
    }
});
</script>

<?php endif; ?>

<?php include 'footer.php'; ?>