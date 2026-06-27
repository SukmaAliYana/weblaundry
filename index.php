<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Laundry CH Avenue</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet"/>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #050510;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* ============================================================
           BACKGROUND GRADIENT YANG LEBIH GEMERLAP
           ============================================================ */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(ellipse at 20% 50%, rgba(0,212,255,0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 50%, rgba(123,47,190,0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 20%, rgba(0,229,160,0.08) 0%, transparent 40%),
                radial-gradient(ellipse at 50% 80%, rgba(245,158,11,0.05) 0%, transparent 40%);
            animation: floatBg 20s ease-in-out infinite alternate;
            z-index: 0;
            filter: blur(1px);
        }

        @keyframes floatBg {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            25% { transform: translate(1%, 0.5%) rotate(0.5deg) scale(1.02); }
            50% { transform: translate(0, 1%) rotate(1deg) scale(1.05); }
            75% { transform: translate(-0.5%, 0.5%) rotate(0.5deg) scale(1.02); }
            100% { transform: translate(0, 0) rotate(0deg) scale(1); }
        }

        /* Tambahan glow bintang di background */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(2px 2px at 20% 30%, rgba(255,255,255,0.3), transparent),
                radial-gradient(2px 2px at 40% 70%, rgba(255,255,255,0.2), transparent),
                radial-gradient(2px 2px at 60% 20%, rgba(255,255,255,0.3), transparent),
                radial-gradient(2px 2px at 80% 60%, rgba(255,255,255,0.2), transparent),
                radial-gradient(1px 1px at 10% 80%, rgba(255,255,255,0.2), transparent),
                radial-gradient(1px 1px at 90% 10%, rgba(255,255,255,0.2), transparent),
                radial-gradient(1px 1px at 50% 50%, rgba(255,255,255,0.1), transparent);
            z-index: 0;
            pointer-events: none;
            animation: twinkle 4s ease-in-out infinite alternate;
        }

        @keyframes twinkle {
            0% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        /* ============================================================
           PARTICLE BACKGROUND CANVAS - LEBIH GEMERLAP
           ============================================================ */
        #particleCanvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            opacity: 1;
        }

        /* ── LOGIN CONTAINER - TRANSPARAN ── */
        .login-container {
            background: rgba(17, 17, 32, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 48px 44px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 
                0 25px 80px rgba(0,0,0,0.5),
                inset 0 1px 0 rgba(255,255,255,0.05),
                0 0 60px rgba(0,212,255,0.05);
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.6s ease-out;
            transition: all 0.4s ease;
        }

        .login-container:hover {
            border-color: rgba(0,212,255,0.15);
            box-shadow: 
                0 25px 80px rgba(0,0,0,0.5),
                inset 0 1px 0 rgba(255,255,255,0.08),
                0 0 80px rgba(0,212,255,0.08);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Decorative glow border */
        .login-container::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 26px;
            background: linear-gradient(135deg, 
                rgba(0,212,255,0.15), 
                rgba(123,47,190,0.15), 
                rgba(0,212,255,0.05)
            );
            z-index: -1;
            opacity: 0.5;
            transition: all 0.5s ease;
            animation: borderGlow 4s ease-in-out infinite alternate;
        }

        @keyframes borderGlow {
            0% { opacity: 0.3; }
            100% { opacity: 0.7; }
        }

        .login-container:hover::before {
            opacity: 0.8;
        }

        /* ── HEADER ── */
        .login-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .login-header .brand-icon {
            font-size: 56px;
            display: block;
            margin-bottom: 8px;
            animation: pulse 3s ease-in-out infinite;
            transition: transform 0.3s ease;
            cursor: default;
            filter: drop-shadow(0 0 20px rgba(0,212,255,0.1));
        }

        .login-header .brand-icon:hover {
            transform: scale(1.15) rotate(-5deg);
            animation: none;
            filter: drop-shadow(0 0 40px rgba(0,212,255,0.2));
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .login-header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
            transition: all 0.3s ease;
            text-shadow: 0 0 30px rgba(0,212,255,0.05);
        }

        .login-header h1:hover {
            background: linear-gradient(135deg, #00d4ff, #7b2fbe, #00d4ff);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 2s ease-in-out infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .login-header .subtitle {
            color: #94a3b8;
            font-size: 13px;
            font-weight: 400;
            margin-top: 4px;
            letter-spacing: 0.3px;
            transition: color 0.3s ease;
        }

        .login-header .subtitle:hover {
            color: #c8d0dc;
        }

        .login-header .brand-sub {
            display: inline-block;
            margin-top: 8px;
            padding: 4px 16px;
            background: rgba(0,212,255,0.08);
            border: 1px solid rgba(0,212,255,0.1);
            border-radius: 20px;
            font-size: 10px;
            color: #00d4ff;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: default;
        }

        .login-header .brand-sub:hover {
            background: rgba(0,212,255,0.15);
            border-color: rgba(0,212,255,0.3);
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(0,212,255,0.1);
        }

        /* ── TOOLTIP ── */
        .tooltip-trigger {
            position: relative;
            cursor: help;
        }

        .tooltip-trigger .tooltip-content {
            visibility: hidden;
            opacity: 0;
            position: absolute;
            bottom: calc(100% + 10px);
            left: 50%;
            transform: translateX(-50%) translateY(10px);
            background: rgba(26, 26, 46, 0.95);
            backdrop-filter: blur(10px);
            color: #e2e8f0;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 400;
            white-space: nowrap;
            border: 1px solid rgba(255,255,255,0.06);
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            pointer-events: none;
        }

        .tooltip-trigger .tooltip-content::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 5px solid transparent;
            border-top-color: rgba(26, 26, 46, 0.95);
        }

        .tooltip-trigger:hover .tooltip-content {
            visibility: visible;
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        @media (max-width: 480px) {
            .tooltip-trigger .tooltip-content {
                font-size: 10px;
                padding: 4px 10px;
                white-space: normal;
                max-width: 180px;
            }
        }

        /* ── ALERT / NOTIFICATION ── */
        .alert-custom {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 500;
            animation: slideDown 0.4s ease-out;
            background: rgba(17, 17, 32, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.06);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-custom .alert-icon {
            font-size: 18px;
            flex-shrink: 0;
        }

        .alert-danger-custom {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.15);
            color: #f87171;
        }

        .alert-success-custom {
            background: rgba(0,229,160,0.1);
            border: 1px solid rgba(0,229,160,0.15);
            color: #00e5a0;
        }

        .alert-warning-custom {
            background: rgba(245,158,11,0.1);
            border: 1px solid rgba(245,158,11,0.15);
            color: #f59e0b;
        }

        /* ── FORM ── */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #94a3b8;
            margin-bottom: 6px;
            transition: color 0.3s ease;
        }

        .form-group label:hover {
            color: #c8d0dc;
        }

        .form-control-dark {
            width: 100%;
            padding: 12px 16px;
            background: rgba(8, 8, 16, 0.6);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 10px;
            color: #e2e8f0;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-control-dark:hover {
            border-color: rgba(0,212,255,0.2);
        }

        .form-control-dark:focus {
            border-color: #00d4ff;
            box-shadow: 0 0 0 3px rgba(0,212,255,0.08), 0 0 30px rgba(0,212,255,0.03);
            transform: scale(1.01);
            background: rgba(8, 8, 16, 0.8);
        }

        .form-control-dark::placeholder {
            color: #4a4a5e;
            transition: color 0.3s ease;
        }

        .form-control-dark:focus::placeholder {
            color: #64748b;
        }

        /* ── PASSWORD TOGGLE ── */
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
            color: #4a4a5e;
            cursor: pointer;
            font-size: 18px;
            padding: 4px;
            transition: all 0.3s ease;
            border-radius: 6px;
        }

        .password-wrapper .toggle-password:hover {
            color: #e2e8f0;
            transform: translateY(-50%) scale(1.1);
            background: rgba(255,255,255,0.05);
        }

        .password-wrapper .toggle-password:active {
            transform: translateY(-50%) scale(0.95);
        }

        /* ── BUTTON ── */
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #00d4ff, #7b2fbe);
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-top: 6px;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(255,255,255,0.1), transparent, rgba(255,255,255,0.1), transparent);
            animation: rotate-border 8s linear infinite;
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .btn-login:hover::before {
            opacity: 1;
        }

        @keyframes rotate-border {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .btn-login:hover {
            transform: translateY(-3px) scale(1.01);
            box-shadow: 0 8px 40px rgba(0,212,255,0.3);
        }

        .btn-login:active {
            transform: translateY(0) scale(0.98);
        }

        .btn-login .btn-text {
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }

        .btn-login:hover .btn-text {
            transform: scale(1.02);
        }

        .btn-login .btn-loader {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.2);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            position: relative;
            z-index: 1;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-login.loading .btn-text {
            display: none;
        }

        .btn-login.loading .btn-loader {
            display: block;
        }

        /* ── FOOTER ── */
        .login-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.04);
            transition: border-color 0.3s ease;
        }

        .login-footer:hover {
            border-top-color: rgba(255,255,255,0.08);
        }

        .login-footer .default-cred {
            font-size: 11px;
            color: #4a4a5e;
            transition: color 0.3s ease;
        }

        .login-footer .default-cred:hover {
            color: #64748b;
        }

        .login-footer .default-cred strong {
            color: #64748b;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .login-footer .default-cred strong:hover {
            color: #00d4ff;
        }

        .login-footer .version {
            font-size: 10px;
            color: #3a3a4e;
            margin-top: 6px;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
        }

        .login-footer .version:hover {
            color: #4a4a5e;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 480px) {
            .login-container {
                padding: 32px 24px 28px;
                background: rgba(17, 17, 32, 0.75);
            }

            .login-header h1 {
                font-size: 22px;
            }

            .login-header .brand-icon {
                font-size: 42px;
            }

            .btn-login {
                font-size: 14px;
                padding: 12px;
            }
        }
    </style>
</head>
<body>

<!-- ============================================================
     PARTICLE BACKGROUND CANVAS
     ============================================================ -->
<canvas id="particleCanvas"></canvas>

<div class="login-container">
    <!-- Header -->
    <div class="login-header">
        <span class="brand-icon tooltip-trigger">
            🧺
            <span class="tooltip-content">Selamat datang di Laundry CH Avenue</span>
        </span>
        <h1 class="tooltip-trigger">
            Laundry Admin
            <span class="tooltip-content">Sistem Manajemen Laundry</span>
        </h1>
        <p class="subtitle">Masuk ke dashboard manajemen laundry</p>
        <span class="brand-sub">✦ CH Avenue ✦</span>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_GET['pesan'])): ?>
        <?php if ($_GET['pesan'] == 'gagal'): ?>
            <div class="alert-custom alert-danger-custom">
                <span class="alert-icon">❌</span>
                <span>Login gagal! Username dan password salah!</span>
            </div>
        <?php elseif ($_GET['pesan'] == 'logout'): ?>
            <div class="alert-custom alert-success-custom">
                <span class="alert-icon">✅</span>
                <span>Anda telah berhasil logout</span>
            </div>
        <?php elseif ($_GET['pesan'] == 'belum_login'): ?>
            <div class="alert-custom alert-danger-custom">
                <span class="alert-icon">⚠️</span>
                <span>Anda harus login untuk mengakses halaman admin</span>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Login Form -->
    <form action="login.php" method="post" id="loginForm">
        <div class="form-group">
            <label class="tooltip-trigger">
                👤 Username
                <span class="tooltip-content">Masukkan username Anda</span>
            </label>
            <input type="text" 
                   class="form-control-dark" 
                   name="username" 
                   placeholder="Masukkan username" 
                   required 
                   autofocus>
        </div>

        <div class="form-group">
            <label class="tooltip-trigger">
                🔒 Password
                <span class="tooltip-content">Masukkan password Anda</span>
            </label>
            <div class="password-wrapper">
                <input type="password" 
                       class="form-control-dark" 
                       name="password" 
                       id="passwordInput"
                       placeholder="Masukkan password" 
                       required>
                <button type="button" 
                        class="toggle-password tooltip-trigger" 
                        onclick="togglePassword()" 
                        title="Tampilkan/Sembunyikan password">
                    👁️
                    <span class="tooltip-content">Klik untuk melihat password</span>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-login" id="loginBtn">
            <span class="btn-text">🚀 Masuk Dashboard</span>
            <span class="btn-loader"></span>
        </button>
    </form>

    <!-- Footer -->
    <div class="login-footer">
        <div class="default-cred tooltip-trigger">
            Web Production : <strong>2026</strong>
            <span class="tooltip-content">Username dan password default</span>
        </div>
        <div class="version">Laundry System v2.0</div>
    </div>
</div>

<script>
    // ============================================================
    // 1. TOGGLE PASSWORD VISIBILITY
    // ============================================================
    function togglePassword() {
        const input = document.getElementById('passwordInput');
        const icon = event.target;
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = '🙈';
        } else {
            input.type = 'password';
            icon.textContent = '👁️';
        }
    }

    // ============================================================
    // 2. LOADING STATE ON SUBMIT
    // ============================================================
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('loginBtn');
        btn.classList.add('loading');
        btn.disabled = true;
    });

    // ============================================================
    // 3. ENTER KEY SUPPORT
    // ============================================================
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            const form = document.getElementById('loginForm');
            const activeElement = document.activeElement;
            if (activeElement && (activeElement.name === 'username' || activeElement.name === 'password')) {
                form.submit();
            }
        }
    });

    // ============================================================
    // 4. AUTO FOCUS ON USERNAME IF NO ALERT
    // ============================================================
    <?php if (!isset($_GET['pesan'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('input[name="username"]').focus();
    });
    <?php endif; ?>

    // ============================================================
    // 5. PARTICLE BACKGROUND SYSTEM - LEBIH GEMERLAP
    // ============================================================
    class Particle {
        constructor(canvas) {
            this.canvas = canvas;
            this.ctx = canvas.getContext('2d');
            this.reset();
        }

        reset() {
            this.x = Math.random() * this.canvas.width;
            this.y = Math.random() * this.canvas.height;
            this.size = Math.random() * 3 + 1;
            this.speedX = (Math.random() - 0.5) * 3.5;
            this.speedY = (Math.random() - 0.5) * 3.5;
            this.opacity = Math.random() * 0.6 + 0.2;
            this.pulse = Math.random() * Math.PI * 2;
        }

        update() {
            this.x += this.speedX;
            this.y += this.speedY;
            this.pulse += 0.02;

            if (this.x > this.canvas.width || this.x < 0) this.speedX *= -1;
            if (this.y > this.canvas.height || this.y < 0) this.speedY *= -1;
        }

        draw() {
            const size = this.size + Math.sin(this.pulse) * 0.5;
            const alpha = this.opacity + Math.sin(this.pulse) * 0.15;
            
            // Glow effect
            const gradient = this.ctx.createRadialGradient(
                this.x, this.y, 0,
                this.x, this.y, size * 4
            );
            
            const colors = [
                `rgba(0, 212, 255, ${alpha * 0.8})`,
                `rgba(123, 47, 190, ${alpha * 0.4})`,
                `rgba(0, 212, 255, ${alpha * 0.1})`,
                'rgba(0, 212, 255, 0)'
            ];
            
            gradient.addColorStop(0, colors[0]);
            gradient.addColorStop(0.3, colors[1]);
            gradient.addColorStop(0.6, colors[2]);
            gradient.addColorStop(1, colors[3]);
            
            this.ctx.beginPath();
            this.ctx.arc(this.x, this.y, size * 4, 0, Math.PI * 2);
            this.ctx.fillStyle = gradient;
            this.ctx.fill();
            
            // Core particle
            this.ctx.beginPath();
            this.ctx.arc(this.x, this.y, size * 0.5, 0, Math.PI * 2);
            this.ctx.fillStyle = `rgba(255, 255, 255, ${alpha * 0.6})`;
            this.ctx.fill();
        }
    }

    let particles = [];
    let particleCanvas, particleCtx;

    function initParticles() {
        particleCanvas = document.getElementById('particleCanvas');
        if (!particleCanvas) return;
        
        particleCtx = particleCanvas.getContext('2d');
        
        const resize = () => {
            particleCanvas.width = window.innerWidth;
            particleCanvas.height = window.innerHeight;
        };
        
        window.addEventListener('resize', resize);
        resize();

        // Lebih banyak particle agar lebih gemerlap
        const particleCount = Math.min(150, Math.floor(window.innerWidth / 5));
        particles = [];
        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle(particleCanvas));
        }

        function animateParticles() {
            if (!particleCtx) return;
            
            particleCtx.clearRect(0, 0, particleCanvas.width, particleCanvas.height);
            
            particles.forEach(p => {
                p.update();
                p.draw();
            });

            // Draw connections with glow
            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const distance = Math.sqrt(dx * dx + dy * dy);
                    
                    if (distance < 180) {
                        const opacity = 1 - (distance / 180);
                        const alpha = opacity * 0.15;
                        
                        // Glow connection
                        particleCtx.beginPath();
                        particleCtx.moveTo(particles[i].x, particles[i].y);
                        particleCtx.lineTo(particles[j].x, particles[j].y);
                        particleCtx.strokeStyle = `rgba(0, 212, 255, ${alpha})`;
                        particleCtx.lineWidth = 0.8;
                        particleCtx.shadowColor = `rgba(0, 212, 255, ${alpha * 0.5})`;
                        particleCtx.shadowBlur = 10;
                        particleCtx.stroke();
                        particleCtx.shadowBlur = 0;
                    }
                }
            }
            
            requestAnimationFrame(animateParticles);
        }

        animateParticles();

        window.addEventListener('resize', () => {
            resize();
            particles.forEach(p => p.canvas = particleCanvas);
        });
    }

    document.addEventListener('DOMContentLoaded', initParticles);
</script>

</body>
</html>