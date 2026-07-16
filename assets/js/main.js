/* ===== main.js – Sistema de Turismo MES ===== */

/* --- Navbar scroll effect --- */
const navbar = document.getElementById('navbar');
if (navbar) {
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });
}

/* --- Mobile nav toggle --- */
const navToggle = document.getElementById('navToggle');
const navLinks = document.getElementById('navLinks');
if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('open');
        const spans = navToggle.querySelectorAll('span');
        navLinks.classList.contains('open')
            ? (spans[0].style.transform = 'rotate(45deg) translate(5px,5px)',
                spans[1].style.opacity = '0',
                spans[2].style.transform = 'rotate(-45deg) translate(5px,-5px)')
            : (spans[0].style.transform = '',
                spans[1].style.opacity = '',
                spans[2].style.transform = '');
    });
    // Close when clicking outside
    document.addEventListener('click', e => {
        if (!navbar.contains(e.target)) navLinks.classList.remove('open');
    });
}

/* --- Flash message auto-dismiss --- */
const flash = document.getElementById('flashMsg');
if (flash) setTimeout(() => flash.remove(), 5000);

/* --- Scroll-triggered animate-in --- */
const animItems = document.querySelectorAll('.animate-in');
if (animItems.length) {
    const observer = new IntersectionObserver(entries => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => entry.target.classList.add('visible'), i * 80);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
    animItems.forEach(el => observer.observe(el));
}

/* --- Smooth scroll for hero button --- */
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

/* --- Password toggle --- */
function togglePass(fieldId, btn) {
    const input = document.getElementById(fieldId);
    if (!input) return;
    const isPass = input.type === 'password';
    input.type = isPass ? 'text' : 'password';
    btn.querySelector('i').className = isPass ? 'fas fa-eye-slash' : 'fas fa-eye';
}

/* --- Password strength indicator --- */
const regPass = document.getElementById('reg-pass');
const strength = document.getElementById('passStrength');
if (regPass && strength) {
    regPass.addEventListener('input', () => {
        const val = regPass.value;
        let score = 0;
        if (val.length >= 6) score++;
        if (val.length >= 10) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        const labels = ['', 'Muy débil', 'Débil', 'Regular', 'Fuerte', 'Muy fuerte'];
        const colors = ['', '#e74c3c', '#e67e22', '#f1c40f', '#27ae60', '#1abc9c'];
        strength.textContent = val.length ? labels[score] || labels[4] : '';
        strength.style.color = val.length ? colors[score] || colors[4] : '';
    });
}

/* --- Password match indicator --- */
const regConfirm = document.getElementById('reg-confirm');
const matchEl = document.getElementById('passMatch');
if (regConfirm && matchEl && regPass) {
    regConfirm.addEventListener('input', () => {
        if (!regConfirm.value) { matchEl.textContent = ''; return; }
        const match = regPass.value === regConfirm.value;
        matchEl.textContent = match ? '✓ Las contraseñas coinciden' : '✗ No coinciden';
        matchEl.style.color = match ? '#27ae60' : '#e74c3c';
    });
}

/* --- Hero particles (canvas) --- */
const particlesEl = document.getElementById('particles');
if (particlesEl) {
    const canvas = document.createElement('canvas');
    canvas.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;pointer-events:none';
    particlesEl.appendChild(canvas);
    const ctx = canvas.getContext('2d');
    let W, H, particles = [];

    function resizeCanvas() {
        W = canvas.width = particlesEl.offsetWidth;
        H = canvas.height = particlesEl.offsetHeight;
    }

    class Particle {
        constructor() { this.reset(); }
        reset() {
            this.x = Math.random() * W;
            this.y = Math.random() * H;
            this.r = Math.random() * 2 + 0.5;
            this.vx = (Math.random() - 0.5) * 0.4;
            this.vy = (Math.random() - 0.5) * 0.4;
            this.alpha = Math.random() * 0.4 + 0.1;
        }
        update() {
            this.x += this.vx;
            this.y += this.vy;
            if (this.x < 0 || this.x > W || this.y < 0 || this.y > H) this.reset();
        }
        draw() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(45,158,82,${this.alpha})`;
            ctx.fill();
        }
    }

    function initParticles() {
        resizeCanvas();
        particles = Array.from({ length: 60 }, () => new Particle());
    }

    function animateParticles() {
        ctx.clearRect(0, 0, W, H);
        particles.forEach(p => { p.update(); p.draw(); });
        requestAnimationFrame(animateParticles);
    }

    window.addEventListener('resize', () => { resizeCanvas(); });
    initParticles();
    animateParticles();
}

/* --- Number counter animation for hero stats --- */
function animateCounter(el, target, duration = 1500) {
    let start = 0;
    const step = target / (duration / 16);
    const timer = setInterval(() => {
        start += step;
        if (start >= target) { el.textContent = target + '+'; clearInterval(timer); }
        else el.textContent = Math.floor(start) + '+';
    }, 16);
}

const heroStats = document.querySelectorAll('.hero-stats .stat span');
if (heroStats.length) {
    const statsObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const val = parseInt(el.textContent);
                if (!isNaN(val)) animateCounter(el, val);
                statsObserver.unobserve(el);
            }
        });
    }, { threshold: 0.5 });
    heroStats.forEach(el => statsObserver.observe(el));
}
