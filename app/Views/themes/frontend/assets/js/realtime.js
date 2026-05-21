/**
 * TOA Realtime Frontend Core
 */
const TOA = {
    apiBase: '/api/v1',
    token: localStorage.getItem('toa_token') || '',

    headers() {
        const h = { 'Content-Type': 'application/json' };
        if (this.token) h['Authorization'] = 'Bearer ' + this.token;
        return h;
    },

    async get(path) {
        const r = await fetch(this.apiBase + path, { headers: this.headers() });
        return r.json();
    },

    async post(path, body) {
        const r = await fetch(this.apiBase + path, {
            method: 'POST',
            headers: this.headers(),
            body: JSON.stringify(body),
        });
        return r.json();
    },

    poll(fn, interval = 5000) {
        fn();
        return setInterval(fn, interval);
    },

    formatTime(iso) {
        if (!iso) return '--:--';
        const d = new Date(iso);
        return d.toLocaleTimeString('it-IT', { hour: '2-digit', minute: '2-digit' });
    },

    animateValue(el, start, end, duration = 600) {
        const range = end - start;
        const startTime = performance.now();
        const step = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const ease = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(start + range * ease);
            if (progress < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    },

    toast(msg, type = 'info') {
        const t = document.createElement('div');
        t.className = 'toast toast-' + type;
        t.textContent = msg;
        t.style.cssText = `
            position:fixed; bottom:calc(64px + 16px); left:50%; transform:translateX(-50%);
            background:var(--bg-elevated); color:var(--text); padding:12px 20px;
            border-radius:12px; border:1px solid var(--border); box-shadow:var(--shadow);
            font-size:14px; z-index:10000; opacity:0; transition:opacity 0.3s;
        `;
        document.body.appendChild(t);
        requestAnimationFrame(() => t.style.opacity = '1');
        setTimeout(() => { t.style.opacity = '0'; setTimeout(() => t.remove(), 300); }, 2500);
    },

    initPing() {
        if (!this.token) return;
        setInterval(() => {
            navigator.sendBeacon?.('/api/ping', JSON.stringify({ user_id: 0 }));
        }, 30000);
    },
};

/* NOTIFICATION BADGE */
async function updateNotifBadge() {
    try {
        // Stub: collegare a /api/notifications/{userId}
    } catch (e) {}
}

/* INTERSECTION OBSERVER for animations */
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('animate-fade-up'); });
}, { threshold: 0.1 });

document.querySelectorAll('.observe').forEach(el => observer.observe(el));
