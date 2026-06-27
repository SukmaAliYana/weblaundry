</div><!-- end .page-body -->
</div><!-- end .main-content -->

<script src="../assets/js/jquery.js"></script>
<script src="../assets/js/bootstrap.min.js"></script>

<script>
// ============================================================
// 1. THEME TOGGLE
// ============================================================
const themeToggle = document.getElementById('themeToggle');
if (themeToggle) {
    const currentTheme = localStorage.getItem('theme') || 'dark';
    if (currentTheme === 'light') {
        document.body.classList.add('light-mode');
        themeToggle.checked = true;
    }

    themeToggle.addEventListener('change', function() {
        if (this.checked) {
            document.body.classList.add('light-mode');
            localStorage.setItem('theme', 'light');
        } else {
            document.body.classList.remove('light-mode');
            localStorage.setItem('theme', 'dark');
        }
    });
}

// ============================================================
// 2. PARTICLE BACKGROUND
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
        this.size = Math.random() * 2 + 1;
        this.speedX = (Math.random() - 0.5) * 0.8;
        this.speedY = (Math.random() - 0.5) * 0.8;
        this.opacity = Math.random() * 0.5 + 0.1;
    }

    update() {
        this.x += this.speedX;
        this.y += this.speedY;

        if (this.x > this.canvas.width || this.x < 0) this.speedX *= -1;
        if (this.y > this.canvas.height || this.y < 0) this.speedY *= -1;
    }

    draw() {
        const isLight = document.body.classList.contains('light-mode');
        const color = isLight ? 'rgba(0,212,255,0.3)' : 'rgba(0,212,255,0.6)';
        
        this.ctx.beginPath();
        this.ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
        this.ctx.fillStyle = color;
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

    const particleCount = Math.min(80, Math.floor(window.innerWidth / 10));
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

        const isLight = document.body.classList.contains('light-mode');
        const connectionColor = isLight ? 'rgba(0,212,255,0.08)' : 'rgba(0,212,255,0.15)';
        
        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const distance = Math.sqrt(dx * dx + dy * dy);
                
                if (distance < 150) {
                    particleCtx.beginPath();
                    particleCtx.moveTo(particles[i].x, particles[i].y);
                    particleCtx.lineTo(particles[j].x, particles[j].y);
                    particleCtx.strokeStyle = connectionColor;
                    particleCtx.lineWidth = 0.8;
                    particleCtx.stroke();
                }
            }
        }
        
        requestAnimationFrame(animateParticles);
    }

    animateParticles();

    // Re-inisialisasi saat resize
    window.addEventListener('resize', () => {
        resize();
        particles.forEach(p => p.canvas = particleCanvas);
    });
}

document.addEventListener('DOMContentLoaded', initParticles);

// Update particles saat tema berubah
if (themeToggle) {
    themeToggle.addEventListener('change', function() {
        setTimeout(() => {
            if (particleCanvas) {
                particles.forEach(p => p.canvas = particleCanvas);
            }
        }, 100);
    });
}

// ============================================================
// 3. WIDGET CUACA - REALISTIC WEATHER
// ============================================================
async function getWeather() {
    const widget = document.getElementById('weatherWidget');
    if (!widget) return;
    
    const loading = widget.querySelector('.weather-loading');
    const content = widget.querySelector('.weather-content');
    const effect = widget.querySelector('.weather-effect');
    
    try {
        const response = await fetch('https://wttr.in/Jakarta?format=j1&lang=id');
        const data = await response.json();
        
        const current = data.current_condition[0];
        const temp = current.temp_C;
        const desc = current.weatherDesc[0].value;
        const humidity = current.humidity;
        const wind = current.windSpeedKmph;
        const weatherCode = current.weatherCode;
        
        // Peta icon cuaca
        const iconMap = {
            '113': '☀️', '116': '⛅', '119': '☁️', '122': '☁️',
            '143': '🌫️', '176': '🌧️', '179': '🌨️', '182': '🌧️',
            '185': '🌧️', '200': '⛈️', '227': '🌨️', '230': '❄️',
            '248': '🌫️', '260': '🌫️', '263': '🌧️', '266': '🌧️',
            '281': '🌧️', '284': '🌧️', '293': '🌧️', '296': '🌧️',
            '299': '🌧️', '302': '🌧️', '305': '🌧️', '308': '🌧️',
            '311': '🌧️', '314': '🌧️', '317': '🌧️', '320': '🌨️',
            '323': '🌨️', '326': '🌨️', '329': '❄️', '332': '❄️',
            '335': '❄️', '338': '❄️', '350': '🌧️', '353': '🌧️',
            '356': '🌧️', '359': '🌧️', '362': '🌧️', '365': '🌧️',
            '368': '🌨️', '371': '🌨️', '374': '🌧️', '377': '🌨️',
            '386': '⛈️', '389': '⛈️', '392': '⛈️', '395': '❄️'
        };
        
        const icon = iconMap[weatherCode] || '🌤️';
        
        // Update UI
        document.getElementById('weatherIcon').textContent = icon;
        document.getElementById('weatherCity').textContent = 'Jakarta';
        document.getElementById('weatherTemp').textContent = `${temp}°C`;
        document.getElementById('weatherDesc').textContent = desc;
        document.getElementById('weatherHumidity').textContent = `${humidity}%`;
        document.getElementById('weatherWind').textContent = `${wind} km/h`;
        
        loading.style.display = 'none';
        content.style.display = 'flex';
        
        // ============================================================
        // WEATHER EFFECT - REALISTIC
        // ============================================================
        if (effect) {
            // Bersihkan effect lama
            effect.innerHTML = '';
            
            // Cuaca hujan
            if (weatherCode == '176' || weatherCode == '182' || weatherCode == '185' ||
                weatherCode == '263' || weatherCode == '266' || weatherCode == '281' ||
                weatherCode == '284' || weatherCode == '293' || weatherCode == '296' ||
                weatherCode == '299' || weatherCode == '302' || weatherCode == '305' ||
                weatherCode == '308' || weatherCode == '311' || weatherCode == '314' ||
                weatherCode == '317' || weatherCode == '350' || weatherCode == '353' ||
                weatherCode == '356' || weatherCode == '359' || weatherCode == '362' ||
                weatherCode == '365' || weatherCode == '374' || weatherCode == '377') {
                
                // Efek hujan
                const rainCount = Math.floor(Math.random() * 30) + 20;
                for (let i = 0; i < rainCount; i++) {
                    const drop = document.createElement('div');
                    drop.className = 'rain-drop';
                    drop.style.left = Math.random() * 100 + '%';
                    drop.style.height = (Math.random() * 15 + 8) + 'px';
                    drop.style.animationDuration = (Math.random() * 0.5 + 0.5) + 's';
                    drop.style.animationDelay = (Math.random() * 2) + 's';
                    drop.style.opacity = Math.random() * 0.4 + 0.1;
                    effect.appendChild(drop);
                }
            }
            
            // Cuaca berawan / mendung
            if (weatherCode == '116' || weatherCode == '119' || weatherCode == '122' || weatherCode == '143') {
                const cloud = document.createElement('div');
                cloud.className = 'cloud';
                cloud.textContent = '☁️';
                cloud.style.top = Math.random() * 30 + 10 + '%';
                cloud.style.left = Math.random() * 50 + 10 + '%';
                cloud.style.fontSize = (Math.random() * 40 + 40) + 'px';
                effect.appendChild(cloud);
                
                // Tambahkan cloud kedua
                const cloud2 = document.createElement('div');
                cloud2.className = 'cloud';
                cloud2.textContent = '☁️';
                cloud2.style.top = Math.random() * 20 + 40 + '%';
                cloud2.style.left = Math.random() * 40 + 50 + '%';
                cloud2.style.fontSize = (Math.random() * 30 + 30) + 'px';
                cloud2.style.animationDelay = '8s';
                effect.appendChild(cloud2);
            }
            
            // Cuaca cerah - efek matahari
            if (weatherCode == '113') {
                const sun = document.createElement('div');
                sun.className = 'sun-glow';
                effect.appendChild(sun);
            }
            
            // Badai petir - efek kilat
            if (weatherCode == '200' || weatherCode == '386' || weatherCode == '389' || weatherCode == '392') {
                // Efek kilat dengan CSS animation
                const flashStyle = document.createElement('style');
                flashStyle.textContent = `
                    @keyframes lightning {
                        0%, 90%, 96% { background: transparent; }
                        92%, 94% { background: rgba(255,255,255,0.8); }
                        98%, 100% { background: transparent; }
                    }
                    .weather-effect.lightning {
                        animation: lightning 6s ease-in-out infinite;
                    }
                `;
                document.head.appendChild(flashStyle);
                effect.classList.add('lightning');
            }
        }
        
    } catch (error) {
        if (loading) {
            loading.innerHTML = '⚠️ Gagal memuat cuaca';
            loading.style.color = '#f87171';
        }
    }
}

// Jalankan cuaca saat halaman dimuat
document.addEventListener('DOMContentLoaded', getWeather);
// Refresh setiap 10 menit
setInterval(getWeather, 600000);

// ============================================================
// 4. SKELETON LOADING
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const skeletonStats = document.getElementById('skeletonStats');
    const statsGrid = document.querySelector('.stats-grid');
    const skeletonTable = document.getElementById('skeletonTable');
    const tableCard = document.querySelector('.dark-card:last-child');
    
    // Sembunyikan skeleton setelah data dimuat
    setTimeout(function() {
        if (skeletonStats) {
            skeletonStats.style.display = 'none';
        }
        if (statsGrid) {
            statsGrid.style.display = 'grid';
        }
        if (skeletonTable) {
            skeletonTable.style.display = 'none';
        }
        if (tableCard) {
            tableCard.style.display = 'block';
        }
    }, 800);
});

// ============================================================
// 5. ANIMATE STAT CARDS ON LOAD
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.stat-card');
    cards.forEach((card, i) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(16px)';
        setTimeout(() => {
            card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, i * 80 + 400); // +400 agar setelah skeleton selesai
    });
});

// ============================================================
// 6. TOOLTIP INTERACTIVE - BETTER UX
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    // Tooltip untuk elemen dengan class .tooltip-trigger
    const triggers = document.querySelectorAll('.tooltip-trigger');
    triggers.forEach(trigger => {
        // Tambahkan event untuk touch devices
        trigger.addEventListener('touchstart', function(e) {
            const content = this.querySelector('.tooltip-content');
            if (content) {
                // Toggle visibility untuk touch
                const isVisible = content.style.visibility === 'visible';
                content.style.visibility = isVisible ? 'hidden' : 'visible';
                content.style.opacity = isVisible ? '0' : '1';
                e.preventDefault();
            }
        });
    });
});

// ============================================================
// 7. ANIMASI COUNTER - ANGKA NAIK
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const statValues = document.querySelectorAll('.stat-value');
    statValues.forEach((element) => {
        const target = parseInt(element.textContent.replace(/[^0-9]/g, ''));
        if (target > 0) {
            let current = 0;
            const increment = Math.ceil(target / 50);
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    clearInterval(timer);
                    current = target;
                }
                // Format angka dengan pemisah ribuan
                element.textContent = current.toLocaleString('id-ID');
            }, 30);
        }
    });
});

// ============================================================
// 8. HOVER EFFECT UNTUK TABEL ROW
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const tableRows = document.querySelectorAll('.dark-table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'rgba(0,212,255,0.03)';
        });
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = 'transparent';
        });
    });
});

// ============================================================
// 9. TOAST NOTIFICATION UNTUK PESAN SUKSES/GAGAL
// ============================================================
function showToast(message, type = 'success') {
    // Cek apakah toast sudah ada
    let toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastContainer';
        toastContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 350px;
        `;
        document.body.appendChild(toastContainer);
    }

    const toast = document.createElement('div');
    const colors = {
        success: 'rgba(0,229,160,0.1)',
        error: 'rgba(239,68,68,0.1)',
        warning: 'rgba(245,158,11,0.1)',
        info: 'rgba(0,212,255,0.1)'
    };
    const borderColors = {
        success: 'rgba(0,229,160,0.3)',
        error: 'rgba(239,68,68,0.3)',
        warning: 'rgba(245,158,11,0.3)',
        info: 'rgba(0,212,255,0.3)'
    };
    const textColors = {
        success: '#00e5a0',
        error: '#f87171',
        warning: '#f59e0b',
        info: '#00d4ff'
    };
    
    toast.style.cssText = `
        background: ${colors[type] || colors.info};
        border: 1px solid ${borderColors[type] || borderColors.info};
        border-radius: 10px;
        padding: 14px 18px;
        color: ${textColors[type] || textColors.info};
        font-size: 14px;
        font-weight: 500;
        font-family: 'Inter', sans-serif;
        backdrop-filter: blur(10px);
        transform: translateX(100%);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        gap: 10px;
    `;
    
    const icons = {
        success: '✅',
        error: '❌',
        warning: '⚠️',
        info: 'ℹ️'
    };
    
    toast.innerHTML = `<span>${icons[type] || 'ℹ️'}</span> ${message}`;
    toastContainer.appendChild(toast);
    
    // Trigger masuk
    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
        toast.style.opacity = '1';
    }, 10);
    
    // Hapus setelah 4 detik
    setTimeout(() => {
        toast.style.transform = 'translateX(100%)';
        toast.style.opacity = '0';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 400);
    }, 4000);
}

// Cek pesan dari URL parameter
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const pesan = urlParams.get('pesan');
    if (pesan === 'sukses') {
        showToast('Data berhasil disimpan!', 'success');
    } else if (pesan === 'gagal') {
        showToast('Gagal menyimpan data!', 'error');
    } else if (pesan === 'dihapus') {
        showToast('Data berhasil dihapus!', 'info');
    }
});

// ============================================================
// 10. SMOOTH SCROLL UNTUK ANCHOR LINK
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// ============================================================
// 11. KEYBOARD SHORTCUT
// ============================================================
document.addEventListener('keydown', function(e) {
    // Ctrl + S untuk save
    if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        const form = document.querySelector('form');
        if (form) {
            form.submit();
        }
    }
    // Escape untuk close modal atau cancel
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('.modal.show');
        modals.forEach(modal => {
            const closeBtn = modal.querySelector('.btn-close, [data-dismiss="modal"]');
            if (closeBtn) {
                closeBtn.click();
            }
        });
    }
});
</script>
</body>
</html>