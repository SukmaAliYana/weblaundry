<?php
include '../koneksi.php';
?>
<?php include 'header.php'; ?>

<style>
/* ── FORM SECTION ── */
.form-container {
  max-width: 550px;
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

/* ── ALERT / NOTIFICATION ── */
.alert-custom {
  padding: 14px 18px;
  border-radius: 9px;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 12px;
  border: 1px solid transparent;
  animation: slideDown 0.4s ease-out;
}
.alert-custom .alert-icon {
  font-size: 20px;
}
.alert-custom .alert-text {
  font-size: 13px;
  font-weight: 500;
}
.alert-success-custom {
  background: rgba(0,229,160,0.08);
  border-color: rgba(0,229,160,0.2);
  color: var(--accent-green);
}
.alert-error-custom {
  background: rgba(239,68,68,0.08);
  border-color: rgba(239,68,68,0.2);
  color: #f87171;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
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
  padding: 12px 16px;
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

/* ── PASSWORD STRENGTH ── */
.password-strength {
  margin-top: 8px;
  height: 4px;
  border-radius: 4px;
  background: var(--border);
  overflow: hidden;
  transition: all 0.3s;
}
.password-strength .strength-bar {
  height: 100%;
  width: 0%;
  border-radius: 4px;
  transition: width 0.4s ease, background 0.4s ease;
}
.password-strength .strength-text {
  font-size: 11px;
  color: var(--text-muted);
  margin-top: 4px;
  display: block;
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
.btn-submit:disabled {
  opacity: 0.5;
  cursor: not-allowed;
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

/* ── INFO CARD ── */
.info-card {
  background: rgba(0,212,255,0.05);
  border: 1px solid rgba(0,212,255,0.1);
  border-radius: 9px;
  padding: 12px 16px;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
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

/* ── PASSWORD REQUIREMENTS ── */
.password-requirements {
  margin-top: 12px;
  padding: 12px 16px;
  background: var(--bg-base);
  border-radius: 8px;
  border: 1px solid var(--border);
}
.password-requirements .req-item {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 12px;
  color: var(--text-muted);
  padding: 3px 0;
}
.password-requirements .req-item .req-icon {
  font-size: 14px;
}
.password-requirements .req-item.valid {
  color: var(--accent-green);
}
.password-requirements .req-item.invalid {
  color: #f87171;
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

/* ── TOGGLE PASSWORD ── */
.password-wrapper {
  position: relative;
}
.password-wrapper .toggle-password {
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: var(--text-muted);
  cursor: pointer;
  font-size: 18px;
  padding: 4px;
  transition: color 0.2s;
}
.password-wrapper .toggle-password:hover {
  color: var(--text-primary);
}
</style>

<div class="dark-card form-container">
  <div class="section-header">
    <div>
      <div class="section-title tooltip-trigger">
        🔑 Ganti Password
        <span class="tooltip-content gradient">Perbarui password akun Anda</span>
      </div>
      <div class="section-sub">Perbarui password akun Anda</div>
    </div>
    <a href="index.php" class="btn-back tooltip-trigger">
      ← Dashboard
      <span class="tooltip-content">Kembali ke halaman dashboard</span>
    </a>
  </div>

  <?php if (isset($_GET['pesan'])): ?>
    <?php if ($_GET['pesan'] == 'sukses'): ?>
      <div class="alert-custom alert-success-custom">
        <span class="alert-icon">✅</span>
        <span class="alert-text">Password berhasil diganti!</span>
      </div>
    <?php elseif ($_GET['pesan'] == 'gagal'): ?>
      <div class="alert-custom alert-error-custom">
        <span class="alert-icon">❌</span>
        <span class="alert-text">Gagal mengganti password. Silakan coba lagi.</span>
      </div>
    <?php elseif ($_GET['pesan'] == 'kosong'): ?>
      <div class="alert-custom alert-error-custom">
        <span class="alert-icon">⚠️</span>
        <span class="alert-text">Password tidak boleh kosong!</span>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <!-- Info Card -->
  <div class="info-card tooltip-trigger">
    <span class="info-icon">ℹ️</span>
    <div class="info-text">
      Masukkan password baru untuk akun <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
    </div>
    <span class="tooltip-content gradient">Informasi akun yang sedang digunakan</span>
  </div>

  <form method="post" action="ganti_password_aksi.php" id="passwordForm">
    <div class="form-group">
      <label class="tooltip-trigger">
        Password Baru
        <span class="tooltip-content gradient">Minimal 6 karakter dengan huruf dan angka</span>
      </label>
      <div class="password-wrapper">
        <input type="password" 
               class="form-control-dark" 
               name="password_baru" 
               id="passwordBaru"
               placeholder="Masukkan password baru minimal 6 karakter" 
               required
               minlength="6">
        <button type="button" class="toggle-password" onclick="togglePassword()" title="Tampilkan/Sembunyikan password">
          👁️
        </button>
      </div>
      
      <!-- Password Strength -->
      <div class="password-strength">
        <div class="strength-bar" id="strengthBar"></div>
      </div>
      <span class="strength-text" id="strengthText">Masukkan password untuk melihat kekuatan</span>
    </div>

    <div class="form-group">
      <label class="tooltip-trigger">
        Konfirmasi Password Baru
        <span class="tooltip-content gradient">Masukkan ulang password yang sama</span>
      </label>
      <div class="password-wrapper">
        <input type="password" 
               class="form-control-dark" 
               name="konfirmasi_password" 
               id="konfirmasiPassword"
               placeholder="Masukkan ulang password baru" 
               required
               minlength="6">
        <button type="button" class="toggle-password" onclick="toggleConfirmPassword()" title="Tampilkan/Sembunyikan password">
          👁️
        </button>
      </div>
      <div id="confirmMessage" style="font-size:12px;margin-top:4px;"></div>
    </div>

    <!-- Password Requirements -->
    <div class="password-requirements">
      <div style="font-size:11px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;">
        Persyaratan Password:
      </div>
      <div class="req-item" id="reqLength">
        <span class="req-icon">⬜</span>
        Minimal 6 karakter
      </div>
      <div class="req-item" id="reqUppercase">
        <span class="req-icon">⬜</span>
        Mengandung huruf kapital
      </div>
      <div class="req-item" id="reqNumber">
        <span class="req-icon">⬜</span>
        Mengandung angka
      </div>
      <div class="req-item" id="reqMatch">
        <span class="req-icon">⬜</span>
        Password dan konfirmasi sama
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn-submit tooltip-trigger" id="submitBtn">
        🔄 Ganti Password
        <span class="tooltip-content">Simpan perubahan password</span>
      </button>
    </div>
  </form>
</div>

<script>
// Toggle password visibility
function togglePassword() {
  const input = document.getElementById('passwordBaru');
  const icon = event.target;
  if (input.type === 'password') {
    input.type = 'text';
    icon.textContent = '🙈';
  } else {
    input.type = 'password';
    icon.textContent = '👁️';
  }
}

function toggleConfirmPassword() {
  const input = document.getElementById('konfirmasiPassword');
  const icon = event.target;
  if (input.type === 'password') {
    input.type = 'text';
    icon.textContent = '🙈';
  } else {
    input.type = 'password';
    icon.textContent = '👁️';
  }
}

// Password strength checker
document.getElementById('passwordBaru').addEventListener('input', function() {
  const password = this.value;
  const strengthBar = document.getElementById('strengthBar');
  const strengthText = document.getElementById('strengthText');
  
  // Check requirements
  const hasLength = password.length >= 6;
  const hasUppercase = /[A-Z]/.test(password);
  const hasNumber = /[0-9]/.test(password);
  
  // Update requirement icons
  updateRequirement('reqLength', hasLength);
  updateRequirement('reqUppercase', hasUppercase);
  updateRequirement('reqNumber', hasNumber);
  
  // Check password match
  checkMatch();
  
  // Calculate strength
  let score = 0;
  if (hasLength) score++;
  if (hasUppercase) score++;
  if (hasNumber) score++;
  if (password.length >= 8) score++;
  
  let percentage = 0;
  let color = '#64748b';
  let text = 'Password sangat lemah';
  
  if (password.length > 0) {
    percentage = (score / 4) * 100;
    
    if (score <= 1) {
      color = '#ef4444';
      text = 'Password lemah';
    } else if (score <= 2) {
      color = '#f59e0b';
      text = 'Password sedang';
    } else if (score <= 3) {
      color = '#3b82f6';
      text = 'Password kuat';
    } else {
      color = '#00e5a0';
      text = 'Password sangat kuat!';
    }
  } else {
    text = 'Masukkan password untuk melihat kekuatan';
  }
  
  strengthBar.style.width = percentage + '%';
  strengthBar.style.background = color;
  strengthText.textContent = text;
  strengthText.style.color = color;
});

// Check password match
document.getElementById('konfirmasiPassword').addEventListener('input', checkMatch);

function checkMatch() {
  const password = document.getElementById('passwordBaru').value;
  const confirm = document.getElementById('konfirmasiPassword').value;
  const message = document.getElementById('confirmMessage');
  const reqMatch = document.getElementById('reqMatch');
  
  if (confirm.length > 0) {
    if (password === confirm) {
      message.innerHTML = '✅ Password cocok';
      message.style.color = '#00e5a0';
      updateRequirement('reqMatch', true);
    } else {
      message.innerHTML = '❌ Password tidak cocok';
      message.style.color = '#f87171';
      updateRequirement('reqMatch', false);
    }
  } else {
    message.innerHTML = '';
    updateRequirement('reqMatch', false);
  }
}

function updateRequirement(id, isValid) {
  const element = document.getElementById(id);
  const icon = element.querySelector('.req-icon');
  if (isValid) {
    element.classList.add('valid');
    element.classList.remove('invalid');
    icon.textContent = '✅';
  } else {
    element.classList.remove('valid');
    element.classList.add('invalid');
    icon.textContent = '⬜';
  }
}

// Validate form before submit
document.getElementById('passwordForm').addEventListener('submit', function(e) {
  const password = document.getElementById('passwordBaru').value;
  const confirm = document.getElementById('konfirmasiPassword').value;
  
  if (password.length < 6) {
    e.preventDefault();
    alert('Password minimal 6 karakter!');
    return false;
  }
  
  if (password !== confirm) {
    e.preventDefault();
    alert('Password dan konfirmasi tidak cocok!');
    return false;
  }
  
  return true;
});

// Auto focus
document.addEventListener('DOMContentLoaded', function() {
  document.getElementById('passwordBaru').focus();
});
</script>

<?php include 'footer.php'; ?>