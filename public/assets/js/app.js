document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('loadingOverlay');

    // Loading overlay on form submit / link navigation
    document.querySelectorAll('form:not(.no-loader)').forEach(f => {
        f.addEventListener('submit', () => { if (overlay) overlay.classList.remove('d-none'); });
    });

    // Toast notifications from server-rendered data
    document.querySelectorAll('.toast-data').forEach(el => {
        showToast(el.dataset.type, el.dataset.msg);
    });

    // Trigger toasts via URL ?success= / ?error=
    const params = new URLSearchParams(location.search);
    if (params.get('success')) showToast('success', params.get('success'));
    if (params.get('error')) showToast('error', params.get('error'));

    // Theme toggle - cycles through all themes
    const themeToggle = document.getElementById('themeToggle');
    const html = document.documentElement;
    const themes = ['light', 'dark', 'ocean', 'forest', 'midnight'];
    const darkThemes = ['dark', 'forest', 'midnight'];
    const themeIcons = { light: '☀️', dark: '🌙', ocean: '🌊', forest: '🌲', midnight: '🌌' };
    function themeBase(t) { return darkThemes.includes(t) ? 'dark' : 'light'; }
    let themeLabels = {};
    try { themeLabels = JSON.parse(themeToggle?.dataset.themes || '{}'); } catch (e) {}
    function syncThemeIcon() {
        if (!themeToggle) return;
        const t = html.getAttribute('data-theme') || 'light';
        themeToggle.textContent = themeIcons[t] || '🎨';
        themeToggle.title = (themeLabels[t] || t) + ' — ' + (themeToggle.dataset.themes ? 'Click to change' : 'Toggle theme');
    }
    syncThemeIcon();
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const cur = html.getAttribute('data-theme') || 'light';
            const idx = Math.max(themes.indexOf(cur), 0);
            const next = themes[(idx + 1) % themes.length];
            html.setAttribute('data-theme', next);
            html.setAttribute('data-bs-theme', themeBase(next));
            document.cookie = 'theme=' + next + ';path=/;max-age=31536000';
            syncThemeIcon();
            showToast('info', (themeIcons[next] || '') + ' ' + (themeLabels[next] || next) + ' theme enabled');
        });
    }

    // Mobile sidebar
    const toggle = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
        document.addEventListener('click', e => {
            if (window.innerWidth <= 991 && sidebar.classList.contains('open')
                && !sidebar.contains(e.target) && !toggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    }

    // Active nav link
    const path = location.pathname.replace(/\/$/, '');
    document.querySelectorAll('.sidebar-nav .nav-link').forEach(a => {
        const href = a.getAttribute('href').replace(/\/$/, '');
        const lastSeg = href.split('/').pop();
        const pathSeg = path.split('/').pop();
        if (path.endsWith(href) || pathSeg === lastSeg || (href.endsWith('/dashboard') && (path === '' || path.endsWith('/ems')))) {
            a.classList.add('active');
        }
    });

    // Global search: filter visible table rows
    const search = document.getElementById('globalSearch');
    if (search) {
        const searchDebounce = (fn, ms) => { let timer; return (...args) => { clearTimeout(timer); timer = setTimeout(() => fn(...args), ms); }; };
        search.addEventListener('input', searchDebounce(() => {
            const q = search.value.toLowerCase().trim();
            document.querySelectorAll('.table tbody tr').forEach(tr => {
                const txt = tr.textContent.toLowerCase();
                tr.style.display = !q || txt.includes(q) ? '' : 'none';
            });
            // Show/hide empty message
            const tbody = search.closest('.main-area')?.querySelector('.table tbody');
            if (tbody) {
                const visible = Array.from(tbody.querySelectorAll('tr')).filter(r => r.style.display !== 'none').length;
                const emptyRow = tbody.querySelector('.empty-state-row') || (() => {
                    const r = document.createElement('tr'); r.className = 'empty-state-row';
                    r.innerHTML = '<td colspan="10" class="text-center py-4 text-muted"><span class="empty-icon">🔍</span><h6>No results found</h6></td>';
                    tbody.appendChild(r); return r;
                })();
                emptyRow.style.display = visible ? 'none' : '';
            }
        }, 200));
    }

    // Smooth sidebar link transitions
    document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
        link.addEventListener('click', (e) => {
            if (overlay) overlay.classList.remove('d-none');
        });
    });

    // Table search for all tables with data-searchable
    document.querySelectorAll('[data-searchable]').forEach(card => {
        const input = card.querySelector('.table-search-input');
        const table = card.querySelector('table');
        const noticeList = card.querySelector('.notice-list');
        if (!input) return;

        if (table) {
            input.addEventListener('input', function() {
                const q = this.value.toLowerCase().trim();
                const rows = table.querySelectorAll('tbody tr');
                let visible = 0;
                rows.forEach(tr => {
                    if (tr.querySelector('.empty-icon') || tr.classList.contains('search-empty-row') || tr.classList.contains('col-empty-row')) return;
                    const txt = tr.textContent.toLowerCase();
                    const show = !q || txt.includes(q);
                    tr.style.display = show ? '' : 'none';
                    if (show) visible++;
                });
                let emptyRow = table.querySelector('.search-empty-row');
                if (!emptyRow) {
                    const cols = table.querySelector('thead tr')?.children.length || 5;
                    emptyRow = document.createElement('tr');
                    emptyRow.className = 'search-empty-row';
                    emptyRow.innerHTML = '<td colspan="' + cols + '" class="text-center py-4" style="color:#333"><span style="font-size:2rem;opacity:.3">🔍</span><h6 style="color:#333">No results found</h6></td>';
                    table.querySelector('tbody').appendChild(emptyRow);
                }
                emptyRow.style.display = visible ? 'none' : '';
                const badge = card.querySelector('.search-count');
                if (badge) badge.textContent = visible + ' found';
            });
        }

        if (noticeList) {
            input.addEventListener('input', function() {
                const q = this.value.toLowerCase().trim();
                const items = noticeList.querySelectorAll('.notice-item');
                let visible = 0;
                items.forEach(item => {
                    const txt = item.textContent.toLowerCase();
                    const show = !q || txt.includes(q);
                    item.style.display = show ? '' : 'none';
                    if (show) visible++;
                });
                const badge = card.querySelector('.search-count');
                if (badge) badge.textContent = visible + ' found';
            });
        }
    });

    // Per-column search for tables with data-col-search
    document.querySelectorAll('[data-col-search]').forEach(card => {
        const table = card.querySelector('table');
        if (!table) return;

        function applyColFilters() {
            const filters = [];
            table.querySelectorAll('.col-search-input').forEach(inp => {
                const idx = parseInt(inp.dataset.colIndex || '0', 10);
                const q = inp.value.toLowerCase().trim();
                if (q) filters.push({ idx, q });
            });
            const rows = table.querySelectorAll('tbody tr');
            let visible = 0;
            rows.forEach(tr => {
                if (tr.querySelector('.empty-icon') || tr.classList.contains('search-empty-row') || tr.classList.contains('col-empty-row')) return;
                const cells = tr.querySelectorAll('td');
                let show = true;
                filters.forEach(f => {
                    const cell = cells[f.idx];
                    if (!cell) { show = false; return; }
                    if (!cell.textContent.toLowerCase().includes(f.q)) show = false;
                });
                tr.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            let emptyRow = table.querySelector('.col-empty-row');
            if (!emptyRow) {
                const cols = table.querySelector('thead tr')?.children.length || 5;
                emptyRow = document.createElement('tr');
                emptyRow.className = 'col-empty-row';
                emptyRow.innerHTML = '<td colspan="' + cols + '" class="text-center py-4"><span style="font-size:2rem;opacity:.3">🔍</span><h6>No matching records</h6></td>';
                table.querySelector('tbody').appendChild(emptyRow);
            }
            emptyRow.style.display = visible ? 'none' : '';
        }

        table.querySelectorAll('.col-search-input').forEach(inp => {
            inp.addEventListener('input', applyColFilters);
        });
    });

    // Auto-dismiss alerts
    document.querySelectorAll('.alert:not(.alert-permanent)').forEach(el => {
        setTimeout(() => { el.style.transition = 'opacity .3s'; el.style.opacity = '0'; setTimeout(() => el.remove(), 300); }, 5000);
    });

    // Table row hover effect for empty rows
    document.querySelectorAll('.table tbody tr').forEach(tr => {
        tr.addEventListener('mouseenter', () => {
            if (tr.classList.contains('empty-row') || tr.classList.contains('empty-state-row')) return;
        });
    });
});

function showToast(type, msg) {
    const stack = document.getElementById('toastStack');
    if (!stack) return;
    const icons = { success: '✅', error: '❌', info: 'ℹ️' };
    const el = document.createElement('div');
    el.className = 'toast-item ' + type;
    el.innerHTML = `<i>${icons[type] || icons.info}</i><div>${msg}</div>`;
    stack.appendChild(el);
    setTimeout(() => { el.style.animation = 'toastFadeOut .3s ease forwards'; }, 3500);
    setTimeout(() => el.remove(), 3900);
}

function generateQR(text, targetId) {
    fetch('/ems/api/qr?text=' + encodeURIComponent(text))
        .then(r => r.json())
        .then(d => { const el = document.getElementById(targetId); if (el) el.src = d.data; })
        .catch(() => {});
}
