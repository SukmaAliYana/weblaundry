<?php
include '../koneksi.php';

// Mengambil data transaksi dari database
$data = mysqli_query($koneksi, "
    SELECT t.*, p.pelanggan_nama 
    FROM transaksi t
    JOIN pelanggan p ON t.transaksi_pelanggan = p.pelanggan_id
    ORDER BY t.transaksi_id DESC
");
?>
<?php include 'header.php'; ?>

<style>
/* ── TABLE SECTION ── */
.section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 16px;
  flex-wrap: wrap;
  gap: 12px;
}
.section-title {
  font-family: 'Space Grotesk', sans-serif;
  font-size: 16px;
  font-weight: 600;
  color: var(--text-primary);
}
.section-sub {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 2px;
}

/* ── BADGE COUNT ── */
.badge-count {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  background: rgba(0,212,255,0.1);
  color: var(--accent-cyan);
  border: 1px solid rgba(0,212,255,0.15);
  padding: 2px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 500;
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

/* ── TABLE ACTION BUTTONS ── */
.btn-action {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 5px 12px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s;
  border: 1px solid transparent;
}
.btn-action:hover {
  text-decoration: none;
  transform: translateY(-1px);
}

.btn-invoice {
  background: rgba(245,158,11,0.1);
  color: var(--accent-amber);
  border-color: rgba(245,158,11,0.15);
}
.btn-invoice:hover {
  background: rgba(245,158,11,0.2);
  color: var(--accent-amber);
  box-shadow: 0 0 20px rgba(245,158,11,0.1);
}

.btn-edit {
  background: rgba(0,212,255,0.1);
  color: var(--accent-cyan);
  border-color: rgba(0,212,255,0.15);
}
.btn-edit:hover {
  background: rgba(0,212,255,0.2);
  color: var(--accent-cyan);
  box-shadow: 0 0 20px rgba(0,212,255,0.1);
}

.btn-delete {
  background: rgba(239,68,68,0.1);
  color: #f87171;
  border-color: rgba(239,68,68,0.15);
}
.btn-delete:hover {
  background: rgba(239,68,68,0.2);
  color: #fca5a5;
  box-shadow: 0 0 20px rgba(239,68,68,0.1);
}

.btn-add {
  background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
  color: #fff;
  border: none;
  padding: 9px 20px;
  border-radius: 9px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
}
.btn-add:hover {
  opacity: 0.88;
  box-shadow: var(--glow-cyan);
  color: #fff;
  text-decoration: none;
  transform: translateY(-1px);
}

/* ── INVOICE CHIP ── */
.invoice-chip {
  font-family: 'Courier New', monospace;
  font-size: 12px;
  color: var(--accent-cyan);
  background: rgba(0,212,255,0.08);
  padding: 3px 10px;
  border-radius: 5px;
  letter-spacing: 0.3px;
  display: inline-block;
}

/* ── PRICE TEXT ── */
.price-text {
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 600;
  color: var(--text-primary);
  font-size: 13px;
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
  .table-responsive-custom {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
  .section-header {
    flex-direction: column;
    align-items: flex-start;
  }
  .btn-add {
    width: 100%;
    justify-content: center;
  }
  .btn-action-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }
  .btn-action {
    justify-content: center;
  }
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
  width: 180px;
  border-radius: 4px;
}
.skeleton-table-wrapper .skeleton-header .skeleton-sub {
  height: 14px;
  width: 100px;
  border-radius: 4px;
  margin-top: 4px;
}
.skeleton-table-wrapper .skeleton-header .skeleton-btn {
  height: 38px;
  width: 140px;
  border-radius: 9px;
}
</style>

<div class="dark-card">
  <!-- ============================================================
       SKELETON LOADING - TRANSAKSI
       ============================================================ -->
  <div class="skeleton-table-wrapper" id="skeletonTransaksi">
    <div class="skeleton-header">
      <div>
        <div class="skeleton-title skeleton"></div>
        <div class="skeleton-sub skeleton"></div>
      </div>
      <div class="skeleton-btn skeleton"></div>
    </div>
    <?php for ($i = 0; $i < 6; $i++): ?>
    <div class="skeleton-table-row">
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton"></div>
      <div class="skeleton-cell skeleton" style="flex:0.7;"></div>
    </div>
    <?php endfor; ?>
  </div>

  <!-- ============================================================
       KONTEN ASLI - Disembunyikan dulu, akan ditampilkan oleh JS
       ============================================================ -->
  <div id="contentTransaksi" style="display:none;">
    <div class="section-header">
      <div>
        <div class="section-title tooltip-trigger">
          📋 Data Transaksi Laundry
          <span class="tooltip-content gradient">Daftar semua transaksi laundry</span>
        </div>
        <div class="section-sub">
          <?= mysqli_num_rows($data) ?> transaksi terdaftar
          <span class="badge-count">🧺 Total</span>
        </div>
      </div>
      <a href="transaksi_tambah.php" class="btn-add tooltip-trigger">
        <span>+</span> Transaksi Baru
        <span class="tooltip-content">Tambah transaksi laundry baru</span>
      </a>
    </div>

    <?php if (mysqli_num_rows($data) > 0): ?>
    <div class="table-responsive-custom">
      <table class="dark-table">
        <thead>
          <tr>
            <th style="width:4%;">#</th>
            <th style="width:12%;">Invoice</th>
            <th style="width:10%;">Tanggal</th>
            <th style="width:15%;">Pelanggan</th>
            <th style="width:8%;">Berat</th>
            <th style="width:10%;">Tgl. Selesai</th>
            <th style="width:12%;">Harga</th>
            <th style="width:10%;">Status</th>
            <th style="width:19%;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($d = mysqli_fetch_array($data)): ?>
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
              } else {
                  echo '<span class="badge-proses">Status ' . $status . '</span>';
              }
              ?>
            </td>
            <td>
              <div style="display:flex;gap:4px;flex-wrap:wrap;" class="btn-action-group">
                <a href="transaksi_invoice.php?id=<?= $d['transaksi_id'] ?>" 
                   target="_blank" 
                   class="btn-action btn-invoice tooltip-trigger">
                  🧾 Invoice
                  <span class="tooltip-content">Lihat / Cetak invoice transaksi</span>
                </a>
                <a href="transaksi_edit.php?id=<?= $d['transaksi_id'] ?>" 
                   class="btn-action btn-edit tooltip-trigger">
                  ✏️ Edit
                  <span class="tooltip-content">Edit data transaksi</span>
                </a>
                <a href="transaksi_hapus.php?id=<?= $d['transaksi_id'] ?>" 
                   class="btn-action btn-delete tooltip-trigger" 
                   onclick="return confirm('Yakin ingin membatalkan transaksi ini?')">
                  🗑️ Batal
                  <span class="tooltip-content">Batalkan transaksi</span>
                </a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <!-- Footer table dengan total data -->
    <div style="margin-top:16px;padding-top:12px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
      <span style="font-size:12px;color:var(--text-muted);">
        Menampilkan <?= mysqli_num_rows($data) ?> data transaksi
      </span>
      <span style="font-size:12px;color:var(--text-muted);">
        Total: <?= mysqli_num_rows($data) ?> transaksi
      </span>
    </div>

    <?php else: ?>
    <!-- Empty State -->
    <div class="empty-state">
      <div class="empty-icon">🧺</div>
      <div class="empty-title">Belum Ada Transaksi</div>
      <div class="empty-text">Mulai tambahkan transaksi laundry pertama Anda</div>
      <br/>
      <a href="transaksi_tambah.php" class="btn-add tooltip-trigger">
        <span>+</span> Transaksi Baru
        <span class="tooltip-content">Tambah transaksi laundry baru</span>
      </a>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
// ============================================================
// SKELETON LOADING - TRANSAKSI
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const skeleton = document.getElementById('skeletonTransaksi');
    const content = document.getElementById('contentTransaksi');
    
    if (skeleton && content) {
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

<?php include 'footer.php'; ?>