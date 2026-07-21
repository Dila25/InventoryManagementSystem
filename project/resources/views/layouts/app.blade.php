<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventory') — InventoryMS</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0f1117;
            --surface: #1a1d27;
            --surface2: #21253a;
            --border: #2e3252;
            --accent: #6c63ff;
            --accent-h: #7c74ff;
            --accent-soft: rgba(108,99,255,.15);
            --text: #e8eaf6;
            --muted: #8b90b8;
            --danger: #ef4444;
            --danger-soft: rgba(239,68,68,.12);
            --success: #10b981;
            --success-soft: rgba(16,185,129,.12);
            --warning: #f59e0b;
            --sidebar-w: 240px;
        }

        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar { width:var(--sidebar-w); background:var(--surface); border-right:1px solid var(--border); display:flex; flex-direction:column; position:fixed; top:0; left:0; bottom:0; z-index:100; }
        .sidebar-brand { padding:24px 20px 20px; border-bottom:1px solid var(--border); }
        .sidebar-brand h1 { font-size:16px; font-weight:700; color:var(--accent); letter-spacing:.5px; display:flex; align-items:center; gap:8px; }
        .sidebar-brand p { font-size:11px; color:var(--muted); margin-top:3px; padding-left:26px; }
        .nav-wrap { flex:1; padding:16px 12px; display:flex; flex-direction:column; gap:4px; }
        .nav-label { font-size:10px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:1.2px; padding:8px 8px 4px; }
        .nav-link { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px; color:var(--muted); text-decoration:none; font-size:14px; font-weight:500; transition:background .15s,color .15s; }
        .nav-link:hover { background:var(--surface2); color:var(--text); }
        .nav-link.active { background:var(--accent-soft); color:var(--accent); }
        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); }
        .user-chip { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px; margin-bottom:8px; background:var(--surface2); }
        .user-avatar { width:32px; height:32px; border-radius:50%; background:var(--accent); display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; color:#fff; flex-shrink:0; }
        .user-info p { font-size:13px; font-weight:600; }
        .user-info span { font-size:11px; color:var(--muted); text-transform:capitalize; }
        .btn-logout { display:flex; align-items:center; gap:10px; width:100%; padding:10px 12px; border-radius:8px; background:none; border:none; cursor:pointer; color:var(--muted); font-size:14px; font-weight:500; transition:background .15s,color .15s; }
        .btn-logout:hover { background:var(--danger-soft); color:var(--danger); }

        /* ── Main ── */
        .main { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-height:100vh; }
        .topbar { background:var(--surface); border-bottom:1px solid var(--border); padding:16px 32px; position:sticky; top:0; z-index:50; }
        .topbar h2 { font-size:18px; font-weight:600; }
        .topbar-sub { font-size:12px; color:var(--muted); margin-top:2px; }
        .content { padding:32px; flex:1; }

        /* ── Cards ── */
        .card { background:var(--surface); border:1px solid var(--border); border-radius:12px; overflow:hidden; }
        .card-header { padding:20px 24px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid var(--border); }
        .card-header h3 { font-size:15px; font-weight:600; }
        .card-body { padding:24px; }

        /* ── Buttons ── */
        .btn { display:inline-flex; align-items:center; gap:7px; padding:9px 18px; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; border:none; text-decoration:none; transition:opacity .15s,transform .1s; }
        .btn:active { transform:scale(.97); }
        .btn-primary { background:var(--accent); color:#fff; }
        .btn-primary:hover { background:var(--accent-h); }
        .btn-danger { background:var(--danger-soft); color:var(--danger); border:1px solid rgba(239,68,68,.3); }
        .btn-danger:hover { background:rgba(239,68,68,.22); }
        .btn-ghost { background:var(--surface2); color:var(--muted); border:1px solid var(--border); }
        .btn-ghost:hover { color:var(--text); }
        .btn-sm { padding:6px 12px; font-size:12px; }
        .btn:disabled { opacity:.5; pointer-events:none; }

        /* ── Table ── */
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        thead th { text-align:left; padding:12px 16px; font-size:11px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:.8px; border-bottom:1px solid var(--border); }
        tbody tr { border-bottom:1px solid var(--border); transition:background .1s; }
        tbody tr:last-child { border-bottom:none; }
        tbody tr:hover { background:var(--surface2); }
        tbody td { padding:14px 16px; font-size:14px; }

        /* ── Badges ── */
        .badge { display:inline-flex; align-items:center; padding:3px 10px; border-radius:100px; font-size:11px; font-weight:600; }
        .badge-purple { background:var(--accent-soft); color:var(--accent); }
        .badge-green { background:var(--success-soft); color:var(--success); }
        .badge-red { background:var(--danger-soft); color:var(--danger); }
        .badge-warn { background:rgba(245,158,11,.12); color:var(--warning); }

        /* ── Forms ── */
        .form-group { margin-bottom:18px; }
        label { display:block; font-size:13px; font-weight:600; color:var(--muted); margin-bottom:6px; }
        input[type=text], input[type=email], input[type=number], input[type=password], select, textarea {
            width:100%; padding:10px 14px; background:var(--surface2); border:1px solid var(--border); border-radius:8px; color:var(--text); font-size:14px; transition:border-color .15s,box-shadow .15s; outline:none;
        }
        input:focus, select:focus, textarea:focus { border-color:var(--accent); box-shadow:0 0 0 3px var(--accent-soft); }
        .field-err-border { border-color:var(--danger) !important; }
        .field-err-msg { font-size:12px; color:var(--danger); margin-top:4px; display:none; }
        textarea { resize:vertical; min-height:88px; }
        select option { background:var(--surface2); }

        /* ── Toolbar / Search ── */
        .toolbar { display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; }
        .toolbar-left { display:flex; align-items:center; gap:10px; }
        .search-wrap { position:relative; }
        .search-wrap svg { position:absolute; left:11px; top:50%; transform:translateY(-50%); pointer-events:none; color:var(--muted); }
        .search-input { padding-left:36px !important; width:280px; }

        /* ── Pagination ── */
        .pagination-bar { display:flex; align-items:center; gap:4px; padding:16px 24px; border-top:1px solid var(--border); flex-wrap:wrap; }
        .pg-info { font-size:12px; color:var(--muted); margin-right:8px; }
        .pg-btn { padding:6px 11px; border-radius:6px; font-size:13px; font-weight:500; background:none; border:1px solid var(--border); color:var(--muted); cursor:pointer; transition:background .12s,color .12s; }
        .pg-btn:hover { background:var(--surface2); color:var(--text); }
        .pg-btn.pg-active { background:var(--accent); color:#fff; border-color:var(--accent); }
        .pg-btn:disabled { opacity:.4; pointer-events:none; }
        .pg-dots { padding:6px 4px; color:var(--muted); font-size:13px; }

        /* ── Spinner / Skeleton ── */
        .spinner { width:30px; height:30px; border:3px solid var(--border); border-top-color:var(--accent); border-radius:50%; animation:spin .7s linear infinite; margin:0 auto; }
        @keyframes spin { to { transform:rotate(360deg); } }
        .loading-box { padding:52px 24px; text-align:center; color:var(--muted); }
        .loading-box p { margin-top:12px; font-size:14px; }

        /* ── Empty state ── */
        .empty-state { text-align:center; padding:56px 24px; color:var(--muted); }
        .empty-state svg { margin:0 auto 14px; opacity:.25; }
        .empty-state p { font-size:15px; font-weight:500; }
        .empty-state small { font-size:13px; }

        /* ── Grid ── */
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        @media(max-width:640px) { .grid-2 { grid-template-columns:1fr; } }

        /* ── Modal ── */
        .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.55); backdrop-filter:blur(4px); z-index:200; align-items:center; justify-content:center; }
        .modal-overlay.open { display:flex; }
        .modal { background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:32px; max-width:480px; width:90%; animation:slideUp .2s ease; }
        @keyframes slideUp { from { transform:translateY(16px); opacity:0; } to { transform:translateY(0); opacity:1; } }
        .modal-icon { width:52px; height:52px; border-radius:50%; background:var(--danger-soft); display:flex; align-items:center; justify-content:center; margin:0 auto 16px; color:var(--danger); }
        .modal h3 { text-align:center; font-size:17px; font-weight:700; margin-bottom:8px; }
        .modal p.modal-sub { text-align:center; font-size:14px; color:var(--muted); margin-bottom:24px; }
        .modal-actions { display:flex; gap:12px; justify-content:center; }

        /* ── Toast ── */
        #toast-container { position:fixed; top:20px; right:20px; z-index:9999; display:flex; flex-direction:column; gap:10px; pointer-events:none; }
        .toast { display:flex; align-items:flex-start; gap:12px; padding:14px 16px 16px; border-radius:12px; background:var(--surface); border:1px solid var(--border); min-width:300px; max-width:380px; box-shadow:0 8px 32px rgba(0,0,0,.45); pointer-events:all; position:relative; overflow:hidden; animation:toastIn .3s cubic-bezier(.2,.8,.4,1); }
        .toast.removing { animation:toastOut .25s ease forwards; }
        @keyframes toastIn { from { transform:translateX(110%); opacity:0; } to { transform:translateX(0); opacity:1; } }
        @keyframes toastOut { from { transform:translateX(0); opacity:1; max-height:120px; } to { transform:translateX(110%); opacity:0; max-height:0; padding:0; } }
        .toast-icon { flex-shrink:0; margin-top:1px; }
        .toast-body { flex:1; min-width:0; }
        .toast-title { font-size:13px; font-weight:700; }
        .toast-msg { font-size:12px; color:var(--muted); margin-top:2px; line-height:1.4; word-break:break-word; }
        .toast-x { background:none; border:none; cursor:pointer; color:var(--muted); padding:0; line-height:1; flex-shrink:0; }
        .toast-x:hover { color:var(--text); }
        .toast-bar { position:absolute; bottom:0; left:0; height:2.5px; border-radius:0 0 0 12px; animation:toastBar 4s linear forwards; }
        @keyframes toastBar { from { width:100%; } to { width:0%; } }
        /* Types */
        .toast-success { border-color:rgba(16,185,129,.3); }
        .toast-success .toast-title { color:var(--success); }
        .toast-success .toast-icon { color:var(--success); }
        .toast-success .toast-bar { background:var(--success); }
        .toast-error { border-color:rgba(239,68,68,.3); }
        .toast-error .toast-title { color:var(--danger); }
        .toast-error .toast-icon { color:var(--danger); }
        .toast-error .toast-bar { background:var(--danger); }
        .toast-warning { border-color:rgba(245,158,11,.3); }
        .toast-warning .toast-title { color:var(--warning); }
        .toast-warning .toast-icon { color:var(--warning); }
        .toast-warning .toast-bar { background:var(--warning); }
        .toast-info { border-color:rgba(108,99,255,.3); }
        .toast-info .toast-title { color:var(--accent); }
        .toast-info .toast-icon { color:var(--accent); }
        .toast-info .toast-bar { background:var(--accent); }
    </style>
</head>
<body>

<!-- Toast container -->
<div id="toast-container"></div>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <h1>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M20 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Z"/>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
            </svg>
            InventoryMS
        </h1>
        <p>Management System</p>
    </div>

    <nav class="nav-wrap">
        <span class="nav-label">Navigation</span>
        <a href="{{ route('inventory.index') }}" class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M20 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Z"/>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
            </svg>
            Inventory Items
        </a>
        <a href="{{ route('companies.index') }}" class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}">
            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            Companies
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-chip">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->email, 0, 1)) }}</div>
            <div class="user-info">
                <p>{{ auth()->user()->name ?? 'Admin' }}</p>
                <span>{{ auth()->user()->role }}</span>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>

<!-- Main -->
<div class="main">
    <header class="topbar">
        <div>
            <h2>@yield('page-title', 'Dashboard')</h2>
            <div class="topbar-sub">@yield('breadcrumb', 'InventoryMS')</div>
        </div>
    </header>
    <div class="content">
        @yield('content')
    </div>
</div>

@stack('modals')

<!-- Global Toast JS + CSRF-aware fetch helper -->
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

// ── Toast ──────────────────────────────────────────────────────────
const TOAST_ICONS = {
    success: `<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>`,
    error:   `<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`,
    warning: `<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`,
    info:    `<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>`,
};
const TOAST_TITLES = { success: 'Success', error: 'Error', warning: 'Warning', info: 'Info' };

function showToast(message, type = 'success', title = null) {
    const c = document.getElementById('toast-container');
    const t = document.createElement('div');
    t.className = `toast toast-${type}`;
    t.innerHTML = `
        <div class="toast-icon">${TOAST_ICONS[type] || TOAST_ICONS.info}</div>
        <div class="toast-body">
            <div class="toast-title">${title || TOAST_TITLES[type]}</div>
            <div class="toast-msg">${escHtml(message)}</div>
        </div>
        <button class="toast-x" onclick="removeToast(this.parentElement)">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="toast-bar"></div>`;
    c.appendChild(t);
    const tid = setTimeout(() => removeToast(t), 4000);
    t._tid = tid;
}

function removeToast(t) {
    if (!t || t.classList.contains('removing')) return;
    clearTimeout(t._tid);
    t.classList.add('removing');
    setTimeout(() => t.remove(), 260);
}

// ── CSRF-aware fetch wrapper ───────────────────────────────────────
async function api(url, opts = {}) {
    const res = await fetch(url, {
        ...opts,
        headers: {
            'X-CSRF-TOKEN': CSRF,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            ...(opts.headers || {}),
        },
    });

    if (res.status === 419) {
        showToast('Your session has expired. Please refresh the page and try again.', 'warning', 'Session Expired');
        throw Object.assign(new Error('CSRF'), { status: 419 });
    }
    if (res.status === 401) {
        window.location.href = '/login';
        throw Object.assign(new Error('Unauthenticated'), { status: 401 });
    }
    return res;
}

// ── Pagination helper ─────────────────────────────────────────────
function buildPagination(data, containerId, fetchFn, currentSearch) {
    const container = document.getElementById(containerId);
    const { current_page: cur, last_page: last, total, per_page: pp } = data;

    if (last <= 1) { container.innerHTML = ''; return; }

    const from = (cur - 1) * pp + 1;
    const to   = Math.min(cur * pp, total);

    let pages = [];
    for (let i = 1; i <= last; i++) {
        if (i === 1 || i === last || Math.abs(i - cur) <= 1) pages.push(i);
        else if (pages[pages.length - 1] !== '…') pages.push('…');
    }

    let html = `<div class="pagination-bar"><span class="pg-info">Showing ${from}–${to} of ${total}</span>`;
    html += `<button class="pg-btn" ${cur === 1 ? 'disabled' : ''} onclick="${fetchFn}(${cur - 1},'${currentSearch}')">‹</button>`;
    pages.forEach(p => {
        if (p === '…') html += `<span class="pg-dots">…</span>`;
        else html += `<button class="pg-btn ${p === cur ? 'pg-active' : ''}" onclick="${fetchFn}(${p},'${currentSearch}')">${p}</button>`;
    });
    html += `<button class="pg-btn" ${cur === last ? 'disabled' : ''} onclick="${fetchFn}(${cur + 1},'${currentSearch}')">›</button>`;
    html += '</div>';
    container.innerHTML = html;
}

// ── XSS helpers ───────────────────────────────────────────────────
function escHtml(s) {
    const d = document.createElement('div');
    d.appendChild(document.createTextNode(String(s ?? '')));
    return d.innerHTML;
}
function escAttr(s) { return escHtml(s).replace(/"/g, '&quot;'); }

// ── Session flash toasts ──────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    @if(session('success'))
        showToast('{{ addslashes(session('success')) }}', 'success');
    @endif
    @if(session('error'))
        showToast('{{ addslashes(session('error')) }}', 'error');
    @endif
});
</script>

@stack('scripts')
</body>
</html>
