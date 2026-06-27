<?php

include '../koneksi.php';

// menangkap id yang dikirim melalui url
$id = $_GET['id'];

// mengambil data pelanggan yang ber id di atas dari tabel pelanggan
$data = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE pelanggan_id='$id'");
$d = mysqli_fetch_array($data);

// Jika data tidak ditemukan
if (!$d) {
    header("Location: pelanggan.php");
    exit;
}
?>
<?php include 'header.php'; ?>

<style>
/* ── FORM SECTION ── */
.form-container {
  max-width: 600px;
  margin: 0 auto;
}

.section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24px;
}
.section-title {
  font-family: 'Space Grotesk', sans-serif;
  font-size: 18px;
  font-weight: 600;
  color: var(--text-primary);
}
.section-sub {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 4px;
}

/* ── FORM STYLES ── */
.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: var(--text-muted);
  margin-bottom: 6px;
}

.form-control-dark {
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
.form-control-dark:focus {
  border-color: var(--accent-cyan);
  box-shadow: 0 0 0 3px rgba(0,212,255,0.1);
}
.form-control-dark::placeholder {
  color: var(--text-muted);
}
.form-control-dark:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* ── BUTTONS ── */
.btn-submit {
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
}
.btn-submit:hover {
  opacity: 0.88;
  box-shadow: var(--glow-cyan);
  color: #fff;
  transform: translateY(-1px);
}

.btn-back {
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
}
.btn-back:hover {
  background: var(--bg-hover);
  color: var(--text-primary);
  border-color: rgba(255,255,255,0.12);
  text-decoration: none;
}

.form-actions {
  display: flex;
  gap: 12px;
  margin-top: 8px;
  padding-top: 20px;
  border-top: 1px solid var(--border);
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
  .form-container {
    padding: 0 10px;
  }
  .section-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
  }
  .form-actions {
    flex-direction: column;
  }
  .form-actions .btn-submit,
  .form-actions .btn-back {
    width: 100%;
    justify-content: center;
  }
}

/* ── INFO CARD ── */
.info-card {
  background: rgba(0,212,255,0.05);
  border: 1px solid rgba(0,212,255,0.1);
  border-radius: 9px;
  padding: 14px 18px;
  margin-bottom: 24px;
  display: flex;
  align-items: center;
  gap: 12px;
}
.info-card .info-icon {
  font-size: 20px;
}
.info-card .info-text {
  font-size: 13px;
  color: var(--text-dim);
}
.info-card .info-text strong {
  color: var(--text-primary);
}
</style>

<div class="dark-card form-container">
  <div class="section-header">
    <div>
      <div class="section-title">✏️ Edit Pelanggan</div>
      <div class="section-sub">Perbarui data pelanggan yang terdaftar</div>
    </div>
    <a href="pelanggan.php" class="btn-back">← Kembali</a>
  </div>

  <!-- Info Card -->
  <div class="info-card">
    <span class="info-icon">🙋</span>
    <div class="info-text">
      Sedang mengedit pelanggan: <strong><?= htmlspecialchars($d['pelanggan_nama']) ?></strong>
    </div>
  </div>

  <form method="post" action="pelanggan_update.php">
    <!-- ID Pelanggan (hidden) -->
    <input type="hidden" name="id" value="<?= $d['pelanggan_id'] ?>">

    <div class="form-group">
      <label>Nama Pelanggan</label>
      <input type="text" 
             class="form-control-dark" 
             name="nama" 
             placeholder="Masukkan nama lengkap pelanggan" 
             value="<?= htmlspecialchars($d['pelanggan_nama']) ?>" 
             required>
    </div>

    <div class="form-group">
      <label>Nomor HP / Telepon</label>
      <input type="number" 
             class="form-control-dark" 
             name="hp" 
             placeholder="Masukkan nomor HP (contoh: 08123456789)" 
             value="<?= htmlspecialchars($d['pelanggan_hp']) ?>" 
             required>
    </div>

    <div class="form-group">
      <label>Alamat</label>
      <textarea class="form-control-dark" 
                name="alamat" 
                placeholder="Masukkan alamat lengkap pelanggan" 
                rows="3"
                style="resize:vertical;min-height:80px;font-family:'Inter',sans-serif;"><?= htmlspecialchars($d['pelanggan_alamat']) ?></textarea>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn-submit">
        💾 Simpan Perubahan
      </button>
      <a href="pelanggan.php" class="btn-back">Batal</a>
    </div>
  </form>
</div>

<?php include 'footer.php'; ?>