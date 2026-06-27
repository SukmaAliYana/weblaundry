<?php

include '../koneksi.php';

// menangkap id yang dikirim melalui url
$id = $_GET['id'];

// mengambil data transaksi
$transaksi = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE transaksi_id='$id'");
$t = mysqli_fetch_array($transaksi);

// Jika data tidak ditemukan
if (!$t) {
    header("Location: transaksi.php");
    exit;
}

// mengambil data pelanggan untuk dropdown
$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY pelanggan_nama ASC");

// menampilkan pakaian dari transaksi
$pakaian = mysqli_query($koneksi, "SELECT * FROM pakaian WHERE pakaian_transaksi='$id'");
?>
<?php include 'header.php'; ?>

<style>
/* ── FORM SECTION ── */
.form-container {
  max-width: 900px;
  margin: 0 auto;
}

.section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24px;
  flex-wrap: wrap;
  gap: 12px;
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
select.form-control-dark option {
  background: var(--bg-card);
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

.btn-add-item {
  background: rgba(0,212,255,0.1);
  color: var(--accent-cyan);
  border: 1px solid rgba(0,212,255,0.15);
  padding: 6px 16px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  display: inline-flex;
  align-items: center;
  gap: 4px;
}
.btn-add-item:hover {
  background: rgba(0,212,255,0.2);
  color: var(--accent-cyan);
}

.btn-remove-item {
  background: rgba(239,68,68,0.1);
  color: #f87171;
  border: 1px solid rgba(239,68,68,0.15);
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 11px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}
.btn-remove-item:hover {
  background: rgba(239,68,68,0.2);
  color: #fca5a5;
}

.form-actions {
  display: flex;
  gap: 12px;
  margin-top: 8px;
  padding-top: 20px;
  border-top: 1px solid var(--border);
}

/* ── ITEMS TABLE ── */
.items-table {
  width: 100%;
  border-collapse: collapse;
  margin: 12px 0 20px;
}
.items-table thead th {
  text-align: left;
  padding: 10px 12px;
  background: rgba(255,255,255,0.03);
  border-bottom: 1px solid var(--border);
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: var(--text-muted);
}
.items-table tbody td {
  padding: 8px 12px;
  border-bottom: 1px solid rgba(255,255,255,0.04);
  vertical-align: middle;
}
.items-table tbody tr:hover {
  background: rgba(255,255,255,0.02);
}

.items-table .item-input {
  width: 100%;
  padding: 8px 12px;
  background: var(--bg-base);
  border: 1px solid var(--border);
  border-radius: 6px;
  color: var(--text-primary);
  font-size: 13px;
  font-family: 'Inter', sans-serif;
  transition: border-color 0.2s;
  outline: none;
}
.items-table .item-input:focus {
  border-color: var(--accent-cyan);
}
.items-table .item-input::placeholder {
  color: var(--text-muted);
}
.items-table .item-input.item-qty {
  width: 80px;
  text-align: center;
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

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
  .form-container {
    padding: 0 10px;
  }
  .section-header {
    flex-direction: column;
    align-items: flex-start;
  }
  .form-actions {
    flex-direction: column;
  }
  .form-actions .btn-submit,
  .form-actions .btn-back {
    width: 100%;
    justify-content: center;
  }
  .items-table {
    display: block;
    overflow-x: auto;
  }
  .items-table .item-input.item-qty {
    width: 60px;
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
</style>

<div class="dark-card form-container">
  <div class="section-header">
    <div>
      <div class="section-title">✏️ Edit Transaksi Laundry</div>
      <div class="section-sub">Perbarui data transaksi yang telah tercatat</div>
    </div>
    <a href="transaksi.php" class="btn-back">← Kembali</a>
  </div>

  <!-- Info Card -->
  <div class="info-card">
    <span class="info-icon">📝</span>
    <div class="info-text">
      Mengedit transaksi: <strong>INVOICE-<?= str_pad($id, 4, '0', STR_PAD_LEFT) ?></strong>
    </div>
  </div>

  <form method="post" action="transaksi_update.php">
    <!-- ID Transaksi (hidden) -->
    <input type="hidden" name="id" value="<?= $t['transaksi_id'] ?>">

    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label>Pelanggan</label>
          <select class="form-control-dark" name="pelanggan" required>
            <option value="">- Pilih Pelanggan -</option>
            <?php while ($d = mysqli_fetch_array($pelanggan)): ?>
              <option value="<?= $d['pelanggan_id'] ?>" 
                      <?= ($d['pelanggan_id'] == $t['transaksi_pelanggan']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($d['pelanggan_nama']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label>Berat Cucian (Kg)</label>
          <input type="number" 
                 class="form-control-dark" 
                 name="berat" 
                 placeholder="Masukkan berat cucian" 
                 step="0.1"
                 value="<?= $t['transaksi_berat'] ?>" 
                 required>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label>Tanggal Selesai</label>
          <input type="date" 
                 class="form-control-dark" 
                 name="tgl_selesai" 
                 value="<?= $t['transaksi_tgl_selesai'] ?>" 
                 required>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label>Status</label>
          <select class="form-control-dark" name="status" required>
            <option value="0" <?= ($t['transaksi_status'] == 0) ? 'selected' : '' ?>>⏳ Proses</option>
            <option value="1" <?= ($t['transaksi_status'] == 1) ? 'selected' : '' ?>>🔄 Dicuci</option>
            <option value="2" <?= ($t['transaksi_status'] == 2) ? 'selected' : '' ?>>✅ Selesai</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Daftar Cucian -->
    <div style="margin-top:24px;margin-bottom:12px;">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
        <h4 style="font-family:'Space Grotesk',sans-serif;font-size:15px;font-weight:600;color:var(--text-primary);margin:0;">
          📋 Daftar Cucian
        </h4>
        <button type="button" class="btn-add-item" onclick="tambahBaris()">
          ➕ Tambah Baris
        </button>
      </div>
    </div>

    <table class="items-table" id="itemsTable">
      <thead>
        <tr>
          <th style="width:60%;">Jenis Pakaian</th>
          <th style="width:25%;text-align:center;">Jumlah</th>
          <th style="width:15%;text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody id="itemsBody">
        <?php 
        $no = 0;
        while ($p = mysqli_fetch_array($pakaian)): 
          $no++;
        ?>
        <tr id="row_<?= $no ?>">
          <td>
            <input type="text" 
                   class="item-input" 
                   name="jenis_pakaian[]" 
                   value="<?= htmlspecialchars($p['pakaian_jenis']) ?>" 
                   placeholder="Contoh: Kemeja, Celana, dll">
          </td>
          <td style="text-align:center;">
            <input type="number" 
                   class="item-input item-qty" 
                   name="jumlah_pakaian[]" 
                   value="<?= $p['pakaian_jumlah'] ?>" 
                   placeholder="0"
                   min="1">
          </td>
          <td style="text-align:center;">
            <?php if ($no > 1): ?>
              <button type="button" class="btn-remove-item" onclick="hapusBaris(this)">✕ Hapus</button>
            <?php else: ?>
              <span style="color:var(--text-muted);font-size:11px;">(wajib)</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
        
        <!-- Baris kosong untuk tambahan (minimal 3 baris) -->
        <?php for ($i = $no + 1; $i <= 5; $i++): ?>
        <tr id="row_<?= $i ?>">
          <td>
            <input type="text" 
                   class="item-input" 
                   name="jenis_pakaian[]" 
                   placeholder="Contoh: Kemeja, Celana, dll">
          </td>
          <td style="text-align:center;">
            <input type="number" 
                   class="item-input item-qty" 
                   name="jumlah_pakaian[]" 
                   placeholder="0"
                   min="1">
          </td>
          <td style="text-align:center;">
            <button type="button" class="btn-remove-item" onclick="hapusBaris(this)">✕ Hapus</button>
          </td>
        </tr>
        <?php endfor; ?>
      </tbody>
    </table>

    <div style="font-size:12px;color:var(--text-muted);margin-bottom:12px;">
      💡 Isi minimal 1 jenis pakaian. Kosongkan jika tidak digunakan.
    </div>

    <div class="form-actions">
      <button type="submit" class="btn-submit">
        💾 Simpan Perubahan
      </button>
      <a href="transaksi.php" class="btn-back">Batal</a>
    </div>
  </form>
</div>

<script>
// Fungsi untuk menambah baris baru
let rowCounter = <?= $no > 5 ? $no : 5 ?>;

function tambahBaris() {
  rowCounter++;
  const tbody = document.getElementById('itemsBody');
  const tr = document.createElement('tr');
  tr.id = 'row_' + rowCounter;
  
  tr.innerHTML = `
    <td>
      <input type="text" 
             class="item-input" 
             name="jenis_pakaian[]" 
             placeholder="Contoh: Kemeja, Celana, dll">
    </td>
    <td style="text-align:center;">
      <input type="number" 
             class="item-input item-qty" 
             name="jumlah_pakaian[]" 
             placeholder="0"
             min="1">
    </td>
    <td style="text-align:center;">
      <button type="button" class="btn-remove-item" onclick="hapusBaris(this)">✕ Hapus</button>
    </td>
  `;
  
  tbody.appendChild(tr);
}

// Fungsi untuk menghapus baris
function hapusBaris(btn) {
  const tr = btn.closest('tr');
  const tbody = document.getElementById('itemsBody');
  const rowCount = tbody.children.length;
  
  // Minimal 1 baris
  if (rowCount <= 1) {
    alert('Minimal harus ada 1 jenis pakaian!');
    return;
  }
  
  tr.remove();
}

// Auto focus pada input pertama
document.addEventListener('DOMContentLoaded', function() {
  const firstInput = document.querySelector('input[name="jenis_pakaian[]"]');
  if (firstInput) firstInput.focus();
});
</script>

<?php include 'footer.php'; ?>