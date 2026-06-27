<?php
include '../koneksi.php';

// Mengambil data pelanggan dari database
$data = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY pelanggan_id DESC");
?>
<?php include 'header.php'; ?>

<style>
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
}
.btn-add:hover {
  opacity: 0.88;
  box-shadow: var(--glow-cyan);
  color: #fff;
  text-decoration: none;
  transform: translateY(-1px);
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
    gap: 12px;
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
       SKELETON LOADING - PELANGGAN
       ============================================================ -->
  <div class="skeleton-table-wrapper" id="skeletonPelanggan">
    <div class="skeleton-header">
      <div>
        <div class="skeleton-title skeleton"></div>
        <div class="skeleton-sub skeleton"></div>
      </div>
      <div class="skeleton-btn skeleton"></div>
    </div>
    <?php for ($i = 0; $i < 5; $i++): ?>
    <div class="skeleton-table-row">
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
  <div id="contentPelanggan" style="display:none;">
    <div class="section-header">
      <div>
        <div class="section-title tooltip-trigger">
          Data Pelanggan
          <span class="tooltip-content gradient">Daftar semua pelanggan terdaftar</span>
        </div>
        <div class="section-sub">
          <?= mysqli_num_rows($data) ?> pelanggan terdaftar
          <span class="badge-count">🙋 Total</span>
        </div>
      </div>
      <a href="pelanggan_tambah.php" class="btn-add tooltip-trigger">
        <span>+</span> Tambah Pelanggan
        <span class="tooltip-content">Tambah pelanggan baru ke sistem</span>
      </a>
    </div>

    <?php if (mysqli_num_rows($data) > 0): ?>
    <div class="table-responsive-custom">
      <table class="dark-table">
        <thead>
          <tr>
            <th style="width:5%;">#</th>
            <th style="width:25%;">Nama Pelanggan</th>
            <th style="width:20%;">No. HP</th>
            <th>Alamat</th>
            <th style="width:15%;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($d = mysqli_fetch_array($data)): ?>
          <tr>
            <td style="color: var(--text-muted); font-size:13px;"><?= $no++ ?></td>
            <td style="font-weight:500; color: var(--text-primary);">
              <?= htmlspecialchars($d['pelanggan_nama']) ?>
            </td>
            <td>
              <span style="display:inline-flex;align-items:center;gap:6px;background:rgba(0,212,255,0.06);padding:3px 10px;border-radius:6px;font-size:12px;color:var(--text-dim);">
                📞 <?= htmlspecialchars($d['pelanggan_hp']) ?>
              </span>
            </td>
            <td style="color: var(--text-dim);">
              <?= htmlspecialchars($d['pelanggan_alamat']) ?>
            </td>
            <td>
              <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <a href="pelanggan_edit.php?id=<?= $d['pelanggan_id'] ?>" 
                   class="btn-action btn-edit tooltip-trigger">
                  ✏️ Edit
                  <span class="tooltip-content">Edit data pelanggan</span>
                </a>
                <a href="pelanggan_hapus.php?id=<?= $d['pelanggan_id'] ?>" 
                   class="btn-action btn-delete tooltip-trigger" 
                   onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">
                  🗑️ Hapus
                  <span class="tooltip-content">Hapus pelanggan dari sistem</span>
                </a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    
    <!-- Footer table dengan total data -->
    <div style="margin-top:16px;padding-top:12px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
      <span style="font-size:12px;color:var(--text-muted);">
        Menampilkan <?= mysqli_num_rows($data) ?> data pelanggan
      </span>
      <span style="font-size:12px;color:var(--text-muted);">
        Total: <?= mysqli_num_rows($data) ?> pelanggan
      </span>
    </div>
    
    <?php else: ?>
    <!-- Empty State -->
    <div class="empty-state">
      <div class="empty-icon">🙋</div>
      <div class="empty-title">Belum Ada Pelanggan</div>
      <div class="empty-text">Mulai tambahkan pelanggan pertama Anda</div>
      <br/>
      <a href="pelanggan_tambah.php" class="btn-add tooltip-trigger">
        <span>+</span> Tambah Pelanggan
        <span class="tooltip-content">Tambah pelanggan baru ke sistem</span>
      </a>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
// ============================================================
// SKELETON LOADING - PELANGGAN
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const skeleton = document.getElementById('skeletonPelanggan');
    const content = document.getElementById('contentPelanggan');
    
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