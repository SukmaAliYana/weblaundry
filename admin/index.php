<?php
include '../koneksi.php';

// Stat queries dengan struktur tabel yang benar
$jml_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelanggan"))['total'];

// Status: 1=Dicuci, 2=Siap Diambil, 3=Selesai
$jml_proses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE transaksi_status=1"))['total'] ?? 0;
$jml_siap = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE transaksi_status=2"))['total'] ?? 0;
$jml_selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE transaksi_status=3"))['total'] ?? 0;
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(transaksi_harga) as total FROM transaksi WHERE transaksi_status=3"))['total'] ?? 0;

// Recent transactions dengan struktur tabel yang benar
$transaksi = mysqli_query($koneksi, "
  SELECT t.*, p.pelanggan_nama as nama_pelanggan
  FROM transaksi t
  JOIN pelanggan p ON t.transaksi_pelanggan = p.pelanggan_id
  ORDER BY t.transaksi_id DESC
  LIMIT 8
");
?>
<?php include 'header.php'; ?>

<style>
/* ── STAT CARDS ── */
.stats-grid {
  display: none; /* Sembunyikan dulu, akan ditampilkan oleh JS */
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}
@media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px)  { .stats-grid { grid-template-columns: 1fr; } }

.stat-card {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 22px 20px;
  position: relative;
  overflow: hidden;
  cursor: default;
  transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
}
.stat-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 40px rgba(0,0,0,0.4);
}

/* Glow variant per card */
.stat-card.cyan  { border-color: rgba(0,212,255,0.2); }
.stat-card.cyan:hover  { box-shadow: 0 0 30px rgba(0,212,255,0.12); }
.stat-card.purple{ border-color: rgba(123,47,190,0.2); }
.stat-card.purple:hover{ box-shadow: 0 0 30px rgba(123,47,190,0.12); }
.stat-card.green { border-color: rgba(0,229,160,0.2); }
.stat-card.green:hover { box-shadow: 0 0 30px rgba(0,229,160,0.12); }
.stat-card.amber { border-color: rgba(245,158,11,0.2); }
.stat-card.amber:hover { box-shadow: 0 0 30px rgba(245,158,11,0.12); }

/* Ambient orb in corner */
.stat-card::before {
  content: '';
  position: absolute;
  width: 100px; height: 100px;
  border-radius: 50%;
  top: -30px; right: -20px;
  opacity: 0.12;
  filter: blur(20px);
}
.stat-card.cyan::before   { background: var(--accent-cyan); }
.stat-card.purple::before { background: var(--accent-purple); }
.stat-card.green::before  { background: var(--accent-green); }
.stat-card.amber::before  { background: var(--accent-amber); }

.stat-icon {
  width: 40px; height: 40px;
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 18px;
  margin-bottom: 16px;
}
.stat-card.cyan   .stat-icon { background: rgba(0,212,255,0.12); }
.stat-card.purple .stat-icon { background: rgba(123,47,190,0.15); }
.stat-card.green  .stat-icon { background: rgba(0,229,160,0.12); }
.stat-card.amber  .stat-icon { background: rgba(245,158,11,0.12); }

.stat-value {
  font-family: 'Space Grotesk', sans-serif;
  font-size: 32px;
  font-weight: 700;
  line-height: 1;
  margin-bottom: 6px;
}
.stat-card.cyan   .stat-value { color: var(--accent-cyan); }
.stat-card.purple .stat-value { color: #a855f7; }
.stat-card.green  .stat-value { color: var(--accent-green); }
.stat-card.amber  .stat-value { color: var(--accent-amber); }

.stat-label {
  font-size: 12.5px;
  color: var(--text-muted);
  font-weight: 500;
}

/* ── WIDE REVENUE CARD ── */
.revenue-card {
  background: linear-gradient(135deg, rgba(0,212,255,0.08) 0%, rgba(123,47,190,0.12) 100%);
  border: 1px solid rgba(0,212,255,0.15);
  border-radius: var(--radius);
  padding: 24px 28px;
  margin-bottom: 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: relative;
  overflow: hidden;
}
.revenue-card::after {
  content: '💰';
  position: absolute;
  right: 28px;
  font-size: 64px;
  opacity: 0.06;
}
.revenue-label {
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: var(--text-muted);
  margin-bottom: 8px;
}
.revenue-value {
  font-family: 'Space Grotesk', sans-serif;
  font-size: 36px;
  font-weight: 700;
  background: linear-gradient(90deg, var(--accent-cyan), #a855f7);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.revenue-sub {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 4px;
}

/* ── TABLE SECTION ── */
.section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 16px;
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

.invoice-chip {
  font-family: 'Courier New', monospace;
  font-size: 12px;
  color: var(--accent-cyan);
  background: rgba(0,212,255,0.08);
  padding: 3px 8px;
  border-radius: 5px;
  letter-spacing: 0.3px;
}

.price-text {
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 600;
  color: var(--text-primary);
  font-size: 13px;
}

.empty-state {
  text-align: center;
  padding: 48px 24px;
  color: var(--text-muted);
}
.empty-state .empty-icon { font-size: 40px; margin-bottom: 12px; }
.empty-state .empty-text { font-size: 14px; }

/* ── SKELETON CUSTOM ── */
.dark-card:last-child {
  display: none; /* Sembunyikan dulu, akan ditampilkan oleh JS */
}

/* ── TABLE RESPONSIVE ── */
@media (max-width: 768px) {
  .table-responsive-custom {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
  .revenue-card {
    flex-direction: column;
    text-align: center;
    gap: 16px;
  }
}
</style>

<!-- ============================================================
     WIDGET CUACA
     ============================================================ -->
<div class="weather-widget" id="weatherWidget">
  <div class="weather-loading">
    <span>🌤️ Memuat cuaca...</span>
  </div>
  <div class="weather-content" style="display:none;">
    <div class="weather-icon" id="weatherIcon">☀️</div>
    <div class="weather-info">
      <div class="weather-city" id="weatherCity">Jakarta</div>
      <div class="weather-temp" id="weatherTemp">28°C</div>
      <div class="weather-desc" id="weatherDesc">Cerah</div>
    </div>
    <div class="weather-details">
      <div class="weather-detail">
        <span>💧</span>
        <span id="weatherHumidity">60%</span>
      </div>
      <div class="weather-detail">
        <span>💨</span>
        <span id="weatherWind">5 km/h</span>
      </div>
    </div>
  </div>
  <div class="weather-effect"></div>
</div>

<!-- ============================================================
     SKELETON LOADING - STAT CARDS
     ============================================================ -->
<div class="skeleton-stats-grid" id="skeletonStats">
  <div class="skeleton-stat">
    <div class="skeleton-icon skeleton"></div>
    <div class="skeleton-value skeleton"></div>
    <div class="skeleton-label skeleton"></div>
  </div>
  <div class="skeleton-stat">
    <div class="skeleton-icon skeleton"></div>
    <div class="skeleton-value skeleton"></div>
    <div class="skeleton-label skeleton"></div>
  </div>
  <div class="skeleton-stat">
    <div class="skeleton-icon skeleton"></div>
    <div class="skeleton-value skeleton"></div>
    <div class="skeleton-label skeleton"></div>
  </div>
  <div class="skeleton-stat">
    <div class="skeleton-icon skeleton"></div>
    <div class="skeleton-value skeleton"></div>
    <div class="skeleton-label skeleton"></div>
  </div>
</div>

<!-- Revenue Banner -->
<div class="revenue-card card-3d">
  <div>
    <div class="revenue-label">Total Pendapatan Bersih</div>
    <div class="revenue-value">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
    <div class="revenue-sub">Dari seluruh transaksi selesai</div>
  </div>
  <a href="laporan.php" class="btn-primary-dark" style="position:relative;z-index:1;">
    Lihat Laporan →
  </a>
</div>

<!-- Stat Cards -->
<div class="stats-grid">
  <div class="stat-card cyan stat-card-hover tooltip-trigger">
    <div class="stat-icon">🙋</div>
    <div class="stat-value"><?= $jml_pelanggan ?></div>
    <div class="stat-label">Total Pelanggan</div>
    <span class="tooltip-content gradient">Jumlah pelanggan terdaftar di sistem</span>
  </div>
  <div class="stat-card amber stat-card-hover tooltip-trigger">
    <div class="stat-icon">🔄</div>
    <div class="stat-value"><?= $jml_proses ?></div>
    <div class="stat-label">Sedang Dicuci</div>
    <span class="tooltip-content gradient">Transaksi yang sedang dalam proses pencucian</span>
  </div>
  <div class="stat-card purple stat-card-hover tooltip-trigger">
    <div class="stat-icon">📦</div>
    <div class="stat-value"><?= $jml_siap ?></div>
    <div class="stat-label">Siap Diambil</div>
    <span class="tooltip-content gradient">Cucian yang sudah siap untuk diambil pelanggan</span>
  </div>
  <div class="stat-card green stat-card-hover tooltip-trigger">
    <div class="stat-icon">✅</div>
    <div class="stat-value"><?= $jml_selesai ?></div>
    <div class="stat-label">Cucian Selesai</div>
    <span class="tooltip-content gradient">Transaksi yang sudah selesai dan diambil</span>
  </div>
</div>

<!-- ============================================================
     SKELETON LOADING - TABLE
     ============================================================ -->
<div class="dark-card" id="skeletonTable">
  <div style="margin-bottom:16px;">
    <div class="skeleton-text skeleton" style="height:20px;width:200px;"></div>
    <div class="skeleton-text skeleton short" style="height:14px;width:120px;margin-top:4px;"></div>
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
  </div>
  <?php endfor; ?>
</div>

<!-- Recent Transactions -->
<div class="dark-card">
  <div class="section-header">
    <div>
      <div class="section-title">Riwayat Transaksi Terbaru</div>
      <div class="section-sub">8 transaksi terakhir di sistem</div>
    </div>
    <a href="transaksi.php" class="btn-ghost">Lihat Semua →</a>
  </div>

  <?php if ($transaksi && mysqli_num_rows($transaksi) > 0): ?>
  <div class="table-responsive-custom">
    <table class="dark-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Invoice</th>
          <th>Pelanggan</th>
          <th>Berat</th>
          <th>Tanggal</th>
          <th>Selesai</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($transaksi)): ?>
        <tr>
          <td style="color: var(--text-muted); font-size:12px;"><?= $no++ ?></td>
          <td><span class="invoice-chip"><?= htmlspecialchars($row['transaksi_id']) ?></span></td>
          <td style="color: var(--text-primary); font-weight:500;"><?= htmlspecialchars($row['nama_pelanggan'] ?? '-') ?></td>
          <td><?= htmlspecialchars($row['transaksi_berat']) ?> kg</td>
          <td><?= htmlspecialchars($row['transaksi_tgl'] ?? '-') ?></td>
          <td><?= htmlspecialchars($row['transaksi_tgl_selesai'] ?? '-') ?></td>
          <td><span class="price-text">Rp <?= number_format($row['transaksi_harga'], 0, ',', '.') ?></span></td>
          <td>
            <?php
              $status = $row['transaksi_status'];
              if ($status == 3) {
                  echo '<span class="badge-selesai">✓ Selesai</span>';
              } elseif ($status == 2) {
                  echo '<span class="badge-proses">⬛ Siap Ambil</span>';
              } elseif ($status == 1) {
                  echo '<span class="badge-dicuci">↺ Dicuci</span>';
              } else {
                  echo '<span class="badge-proses">Status ' . $status . '</span>';
              }
            ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">🧺</div>
    <div class="empty-text">Belum ada transaksi.</div>
  </div>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>