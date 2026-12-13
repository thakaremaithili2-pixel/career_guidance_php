// script.js - UI enhancements for the Career Guidance System
// Theme toggle, skill radar, career search and small helpers. No external libraries.

(function () {
    // Apply the saved theme as early as possible
    try {
        if (localStorage.getItem('cg-theme') === 'dark') document.documentElement.dataset.theme = 'dark';
    } catch (e) { /* storage unavailable */ }
})();

document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;

    const toTop = document.createElement('button');
    toTop.className = 'to-top';
    toTop.setAttribute('aria-label', 'Back to top');
    toTop.textContent = '↑';
    toTop.addEventListener('click', () => window.scrollTo(0, 0));
    body.appendChild(toTop);

    window.addEventListener('scroll', function () {
        toTop.classList.toggle('show', window.scrollY > 400);
    }, { passive: true });

    function toast(msg) {
        let t = document.querySelector('.toast');
        if (!t) { t = document.createElement('div'); t.className = 'toast'; body.appendChild(t); }
        t.textContent = msg;
        t.classList.add('show');
        clearTimeout(t._timer);
        t._timer = setTimeout(() => t.classList.remove('show'), 2400);
    }

    /* ---------- Theme toggle ---------- */
    document.querySelectorAll('.theme-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const dark = document.documentElement.dataset.theme !== 'dark';
            if (dark) document.documentElement.dataset.theme = 'dark';
            else delete document.documentElement.dataset.theme;
            try { localStorage.setItem('cg-theme', dark ? 'dark' : 'light'); } catch (e) { }
        });
    });

    /* ---------- Active nav link ---------- */
    const page = location.pathname.split('/').pop();
    document.querySelectorAll('.nav-links a').forEach(a => {
        if (a.getAttribute('href') === page) a.classList.add('active');
    });

    /* ---------- Bars and rings (shown directly) ---------- */
    document.querySelectorAll('.bar-fill[data-w]').forEach(b => b.style.width = b.dataset.w + '%');
    document.querySelectorAll('.ring[data-p]').forEach(r => r.style.setProperty('--p', parseFloat(r.dataset.p) || 0));

    /* ---------- Skill radar (SVG) ---------- */
    const NS = 'http://www.w3.org/2000/svg';
    function drawRadar(svg, values, labels) {
        const size = 260, cx = 130, cy = 125, R = 92, n = values.length;
        svg.setAttribute('viewBox', '0 0 ' + size + ' ' + (size - 10));
        if (!svg._built) {
            svg.innerHTML = '<defs><linearGradient id="radarGrad" x1="0" y1="0" x2="1" y2="1">' +
                '<stop offset="0%" stop-color="#5B4FE0"/><stop offset="100%" stop-color="#E0529C"/></linearGradient></defs>';
            for (let ring = 1; ring <= 5; ring++) {
                const pts = [];
                for (let i = 0; i < n; i++) pts.push(point(i, (R * ring) / 5));
                const poly = document.createElementNS(NS, 'polygon');
                poly.setAttribute('class', 'grid-ring');
                poly.setAttribute('points', pts.map(p => p.join(',')).join(' '));
                svg.appendChild(poly);
            }
            for (let i = 0; i < n; i++) {
                const [x, y] = point(i, R);
                const line = document.createElementNS(NS, 'line');
                line.setAttribute('class', 'axis');
                line.setAttribute('x1', cx); line.setAttribute('y1', cy);
                line.setAttribute('x2', x); line.setAttribute('y2', y);
                svg.appendChild(line);
                const [tx, ty] = point(i, R + 16);
                const text = document.createElementNS(NS, 'text');
                text.setAttribute('x', tx); text.setAttribute('y', ty + 3);
                text.setAttribute('text-anchor', Math.abs(tx - cx) < 5 ? 'middle' : (tx > cx ? 'start' : 'end'));
                text.textContent = labels[i];
                svg.appendChild(text);
            }
            svg._shape = document.createElementNS(NS, 'polygon');
            svg._shape.setAttribute('class', 'shape');
            svg.appendChild(svg._shape);
            svg._dots = values.map(() => {
                const c = document.createElementNS(NS, 'circle');
                c.setAttribute('class', 'dot'); c.setAttribute('r', 4);
                svg.appendChild(c);
                return c;
            });
            svg._built = true;
        }
        const pts = values.map((v, i) => point(i, (R * Math.max(v, 0.15)) / 5));
        svg._shape.setAttribute('points', pts.map(p => p.join(',')).join(' '));
        pts.forEach((p, i) => { svg._dots[i].setAttribute('cx', p[0]); svg._dots[i].setAttribute('cy', p[1]); });

        function point(i, r) {
            const a = (Math.PI * 2 * i) / n - Math.PI / 2;
            return [+(cx + r * Math.cos(a)).toFixed(1), +(cy + r * Math.sin(a)).toFixed(1)];
        }
    }

    document.querySelectorAll('svg.radar[data-values]').forEach(function (svg) {
        drawRadar(svg, svg.dataset.values.split(',').map(Number), svg.dataset.labels.split(','));
    });

    /* ---------- Assessment: live sliders + radar + profile ---------- */
    const form = document.getElementById('assessmentForm');
    if (form) {
        const levels = ['🌱 New', '🔰 Beginner', '📗 Basic', '⚙️ Comfortable', '🚀 Strong', '🏆 Expert'];
        const sliders = Array.from(form.querySelectorAll('input[type="range"]'));
        const liveRadar = document.getElementById('liveRadar');
        const profileTag = document.getElementById('profileTag');
        const labels = sliders.map(s => s.dataset.short || s.name);

        const archetypes = [
            { keys: ['python', 'mathematics'], name: '🧠 The Data Thinker' },
            { keys: ['java', 'problem_solving'], name: '🛠️ The System Builder' },
            { keys: ['web_development', 'communication'], name: '🎨 The Creative Builder' },
            { keys: ['sql', 'problem_solving'], name: '🗄️ The Data Architect' },
            { keys: ['communication', 'mathematics'], name: '📊 The Strategist' },
            { keys: ['python', 'problem_solving'], name: '🤖 The AI Explorer' },
            { keys: ['web_development', 'sql'], name: '🌐 The Full-Stack Maker' },
        ];

        function update() {
            const vals = {};
            sliders.forEach(s => {
                vals[s.name] = +s.value;
                s.style.setProperty('--fill', (s.value / s.max) * 100 + '%');
                const out = document.getElementById(s.id + '_val');
                if (out) out.textContent = s.value;
                const chip = document.getElementById(s.id + '_lvl');
                if (chip) chip.textContent = levels[s.value];
            });
            if (liveRadar) drawRadar(liveRadar, sliders.map(s => +s.value), labels);
            if (profileTag) {
                let best = archetypes[0], bestScore = -1;
                archetypes.forEach(a => {
                    const sc = a.keys.reduce((t, k) => t + (vals[k] || 0), 0);
                    if (sc > bestScore) { bestScore = sc; best = a; }
                });
                const total = Object.values(vals).reduce((a, b) => a + b, 0);
                profileTag.textContent = total === 0 ? '🌱 Fresh Start' : best.name;
            }
        }
        sliders.forEach(s => s.addEventListener('input', update));
        update();

        form.addEventListener('submit', function (e) {
            const interest = document.getElementById('interest');
            if (interest && interest.value === '') {
                e.preventDefault();
                toast('Please select your primary area of interest.');
                interest.focus();
                return;
            }
            const btn = form.querySelector('button[type="submit"]');
            if (btn) { btn.textContent = '🤖 Analysing your skills…'; btn.style.opacity = '0.85'; }
        });

        const resetBtn = document.getElementById('resetSliders');
        if (resetBtn) resetBtn.addEventListener('click', () => { sliders.forEach(s => s.value = 3); update(); });
    }

    /* ---------- Password visibility + strength ---------- */
    document.querySelectorAll('.pw-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = btn.parentElement.querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
            btn.textContent = input.type === 'password' ? '👁️' : '🙈';
        });
    });
    const pw = document.querySelector('input[data-strength]');
    if (pw) {
        const bar = document.querySelector('.pw-meter div');
        const lbl = document.querySelector('.pw-label');
        pw.addEventListener('input', function () {
            const v = pw.value;
            let s = 0;
            if (v.length >= 6) s++;
            if (v.length >= 10) s++;
            if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++;
            if (/\d/.test(v)) s++;
            if (/[^A-Za-z0-9]/.test(v)) s++;
            const info = [['', '#ccc'], ['Weak', '#D8503F'], ['Fair', '#E0972E'], ['Good', '#C9B52E'], ['Strong', '#128F76'], ['Excellent', '#5B4FE0']][s];
            bar.style.width = (s / 5) * 100 + '%';
            bar.style.background = info[1];
            lbl.textContent = v ? 'Strength: ' + info[0] : '';
        });
    }

    /* ---------- Textarea character count ---------- */
    document.querySelectorAll('textarea[maxlength]').forEach(function (ta) {
        const c = document.createElement('div');
        c.className = 'char-count';
        ta.after(c);
        const upd = () => c.textContent = ta.value.length + ' / ' + ta.maxLength;
        ta.addEventListener('input', upd);
        upd();
    });

    /* ---------- Career explorer: search, filter, flip ---------- */
    const grid = document.querySelector('.career-grid');
    if (grid) {
        const cards = Array.from(grid.querySelectorAll('.career-card'));
        const search = document.getElementById('careerSearch');
        const empty = document.querySelector('.empty-state');
        let activeChip = 'all';
        function filter() {
            const q = (search.value || '').toLowerCase();
            let shown = 0;
            cards.forEach(c => {
                const text = c.dataset.search;
                const ok = text.includes(q) && (activeChip === 'all' || text.includes(activeChip));
                c.style.display = ok ? '' : 'none';
                if (ok) shown++;
            });
            empty.style.display = shown ? 'none' : 'block';
        }
        search.addEventListener('input', filter);
        document.querySelectorAll('.chip').forEach(ch => ch.addEventListener('click', function () {
            document.querySelectorAll('.chip').forEach(x => x.classList.remove('active'));
            ch.classList.add('active');
            activeChip = ch.dataset.filter;
            filter();
        }));
        cards.forEach(c => {
            c.addEventListener('click', () => c.classList.toggle('flipped'));
            c.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); c.classList.toggle('flipped'); } });
        });
    }

    /* ---------- Copy / print helpers ---------- */
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const text = btn.dataset.copy;
            if (navigator.clipboard) navigator.clipboard.writeText(text).then(() => toast('📋 Copied to clipboard!'), () => toast(text));
            else toast(text);
        });
    });
    document.querySelectorAll('[data-print]').forEach(b => b.addEventListener('click', () => window.print()));

    /* ---------- Auto-dismiss success alerts ---------- */
    document.querySelectorAll('.alert-success').forEach(function (alertBox) {
        setTimeout(function () {
            alertBox.remove();
        }, 6000);
    });
});
