<?php
include '../koneksi.php';

// mengambil data harga per kilo dari tabel harga
$data = mysqli_query($koneksi, "SELECT harga_per_kilo FROM harga");
$d = mysqli_fetch_array($data);

// Jika tidak ada data harga, buat default
if (!$d) {
    mysqli_query($koneksi, "INSERT INTO harga (harga_per_kilo) VALUES (5000)");
    $data = mysqli_query($koneksi, "SELECT harga_per_kilo FROM harga");
    $d = mysqli_fetch_array($data);
}
?>
<?php include 'header.php'; ?>

<style>
/* ── FORM SECTION ── */
.form-container {
  max-width: 550px;
  margin: 0 auto;
  padding-bottom: 10px;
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

/* ── PRICE DISPLAY - DIPERBAIKI ── */
.price-display {
  background: linear-gradient(135deg, rgba(0,212,255,0.08), rgba(123,47,190,0.08));
  border: 1px solid rgba(0,212,255,0.1);
  border-radius: 12px;
  padding: 20px 24px;
  text-align: center;
  margin-bottom: 28px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}
.price-display .price-label {
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1.5px;
  color: var(--text-muted);
  margin-bottom: 4px;
}
.price-display .price-value {
  font-family: 'Space Grotesk', sans-serif;
  font-size: 28px;
  font-weight: 700;
  background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  line-height: 1.3;
  word-break: break-word;
}
.price-display .price-per {
  font-size: 16px;
  color: var(--text-muted);
  -webkit-text-fill-color: var(--text-muted);
}

/* ── FORM STYLES ── */
.form-group {
  margin-bottom: 20px;
  text-align: center;
}

.form-group label {
  display: block;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: var(--text-muted);
  margin-bottom: 6px;
  text-align: center;
}

.form-control-wrapper {
  position: relative;
  max-width: 300px;
  margin: 0 auto;
}

.form-control-dark {
  width: 100%;
  padding: 12px 16px;
  background: var(--bg-base);
  border: 1px solid var(--border);
  border-radius: 9px;
  color: var(--text-primary);
  font-size: 18px;
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 600;
  transition: border-color 0.2s, box-shadow 0.2s;
  outline: none;
  text-align: center;
}
.form-control-dark:focus {
  border-color: var(--accent-cyan);
  box-shadow: 0 0 0 3px rgba(0,212,255,0.1);
}
.form-control-dark::placeholder {
  color: var(--text-muted);
  font-weight: 400;
  text-align: center;
}

/* ── BUTTONS ── */
.btn-submit {
  background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
  color: #fff;
  border: none;
  padding: 12px 28px;
  border-radius: 9px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  width: 100%;
  justify-content: center;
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
  justify-content: center;
}

/* ── INFO CARD ── */
.info-card {
  background: rgba(245,158,11,0.05);
  border: 1px solid rgba(245,158,11,0.1);
  border-radius: 9px;
  padding: 12px 16px;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  text-align: center;
}
.info-card .info-icon {
  font-size: 18px;
}
.info-card .info-text {
  font-size: 12px;
  color: var(--text-dim);
}
.info-card .info-text strong {
  color: var(--text-primary);
}

/* ── HINT TEXT ── */
.hint-text {
  font-size: 12px;
  color: var(--text-muted);
  margin-bottom: 16px;
  text-align: center;
}

/* ── QUICK INFO ── */
.quick-info {
  margin-top: 20px;
  padding-top: 16px;
  border-top: 1px solid var(--border);
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
.quick-info .quick-item {
  background: var(--bg-base);
  padding: 12px 16px;
  border-radius: 8px;
  text-align: center;
}
.quick-info .quick-item .quick-label {
  font-size: 10px;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}
.quick-info .quick-item .quick-value {
  font-family: 'Space Grotesk', sans-serif;
  font-size: 16px;
  font-weight: 600;
  color: var(--accent-cyan);
}
.quick-info .quick-item .quick-value.purple {
  color: var(--accent-purple);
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
  .price-display .price-value {
    font-size: 22px;
  }
  .price-display .price-per {
    font-size: 14px;
  }
  .form-actions {
    flex-direction: column;
  }
  .form-actions .btn-submit,
  .form-actions .btn-back {
    width: 100%;
    justify-content: center;
  }
  .form-control-wrapper {
    max-width: 100%;
  }
  .quick-info {
    grid-template-columns: 1fr;
  }
}

/* ── ANIMATION ── */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
.dark-card {
  animation: fadeInUp 0.4s ease-out;
}

/* ── INPUT NUMBER ARROW HIDE ── */
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
input[type=number] {
  -moz-appearance: textfield;
}
</style>

<div class="dark-card form-container">
  <div class="section-header">
    <div>
      <div class="section-title tooltip-trigger">
        💰 Pengaturan Harga Laundry
        <span class="tooltip-content gradient">Kelola harga per kilogram laundry</span>
      </div>
      <div class="section-sub">Atur harga per kilogram cucian</div>
    </div>
    <a href="index.php" class="btn-back tooltip-trigger">
      ← Dashboard
      <span class="tooltip-content">Kembali ke halaman dashboard</span>
    </a>
  </div>

  <!-- Info Card -->
  <div class="info-card tooltip-trigger">
    <span class="info-icon">ℹ️</span>
    <div class="info-text">
      Harga ini akan digunakan sebagai acuan perhitungan biaya laundry per kilogram
    </div>
    <span class="tooltip-content gradient">Informasi tentang fungsi harga</span>
  </div>

  <!-- Price Display - DIPERBAIKI -->
  <div class="price-display tooltip-trigger">
    <div class="price-label">Harga Saat Ini</div>
    <div class="price-value">
      Rp <?= number_format($d['harga_per_kilo'], 0, ',', '.') ?>
      <span class="price-per">/ Kg</span>
    </div>
    <span class="tooltip-content">Harga per kilogram yang sedang berlaku</span>
  </div>

  <form method="post" action="harga_update.php">
  <div class="form-group">
    <label class="tooltip-trigger">
      ✏️ Ubah Harga per Kilogram
      <span class="tooltip-content gradient">Masukkan harga baru per kilogram</span>
    </label>
    <div class="form-control-wrapper tooltip-trigger">
      <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-weight:600;font-size:16px;">Rp</span>
      <input type="number" 
             class="form-control-dark" 
             name="harga" 
             value="<?= $d['harga_per_kilo'] ?>" 
             placeholder="Masukkan harga baru"
             style="padding-left:44px;"
             min="0"
             required>
      <span class="tooltip-content">Contoh: 7000 (tanpa titik)</span>
    </div>
  </div>

  <div class="hint-text tooltip-trigger">
    💡 Masukkan angka tanpa titik atau koma (contoh: 7000)
    <span class="tooltip-content">Gunakan angka murni tanpa pemisah</span>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn-submit tooltip-trigger">
      💾 Update Harga
      <span class="tooltip-content">Simpan perubahan harga</span>
    </button>
  </div>
</form>

  <!-- Quick Info -->
  <div class="quick-info">
    <div class="quick-item tooltip-trigger">
      <div class="quick-label">Contoh 2 Kg</div>
      <div class="quick-value">
        Rp <?= number_format($d['harga_per_kilo'] * 2, 0, ',', '.') ?>
      </div>
      <span class="tooltip-content">Total harga untuk 2 kg laundry</span>
    </div>
    <div class="quick-item tooltip-trigger">
      <div class="quick-label">Contoh 5 Kg</div>
      <div class="quick-value purple">
        Rp <?= number_format($d['harga_per_kilo'] * 5, 0, ',', '.') ?>
      </div>
      <span class="tooltip-content">Total harga untuk 5 kg laundry</span>
    </div>
  </div>
</div>

<script>
// Auto focus pada input
document.addEventListener('DOMContentLoaded', function() {
    const input = document.querySelector('input[name="harga"]');
    if (input) {
        input.focus();
        input.select();
    }
});

// ============================================================
// TOOLTIP INTERACTIVE - BETTER UX
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const triggers = document.querySelectorAll('.tooltip-trigger');
    triggers.forEach(trigger => {
        trigger.addEventListener('touchstart', function(e) {
            const content = this.querySelector('.tooltip-content');
            if (content) {
                const isVisible = content.style.visibility === 'visible';
                content.style.visibility = isVisible ? 'hidden' : 'visible';
                content.style.opacity = isVisible ? '0' : '1';
                e.preventDefault();
            }
        });
    });
});
</script>

<?php include 'footer.php'; ?>