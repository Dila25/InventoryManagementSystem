<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — InventoryMS</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0f1117; --surface: #1a1d27; --surface2: #21253a; --border: #2e3252;
            --accent: #6c63ff; --accent-h: #7c74ff; --accent-soft: rgba(108,99,255,.15);
            --text: #e8eaf6; --muted: #8b90b8;
            --danger: #ef4444; --danger-soft: rgba(239,68,68,.12);
            --success: #10b981; --warning: #f59e0b;
        }
        body { font-family:'Segoe UI',system-ui,sans-serif; background:var(--bg); color:var(--text); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }

        /* Card */
        .wrap { width:100%; max-width:400px; }
        .logo { text-align:center; margin-bottom:36px; }
        .logo-icon { width:60px; height:60px; border-radius:18px; background:var(--accent); display:inline-flex; align-items:center; justify-content:center; margin-bottom:14px; box-shadow:0 0 32px rgba(108,99,255,.35); }
        .logo h1 { font-size:22px; font-weight:700; }
        .logo p { font-size:13px; color:var(--muted); margin-top:4px; }
        .card { background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:36px; }
        .card h2 { font-size:17px; font-weight:700; margin-bottom:5px; }
        .card .sub { font-size:13px; color:var(--muted); margin-bottom:28px; }

        /* Form */
        .form-group { margin-bottom:18px; }
        label { display:block; font-size:13px; font-weight:600; color:var(--muted); margin-bottom:6px; }
        input { width:100%; padding:11px 14px; background:var(--surface2); border:1px solid var(--border); border-radius:8px; color:var(--text); font-size:14px; outline:none; transition:border-color .15s,box-shadow .15s; }
        input:focus { border-color:var(--accent); box-shadow:0 0 0 3px var(--accent-soft); }
        input.err { border-color:var(--danger); }
        .field-err { font-size:12px; color:var(--danger); margin-top:5px; }
        .btn-login { width:100%; padding:12px; background:var(--accent); color:#fff; border:none; border-radius:8px; font-size:15px; font-weight:600; cursor:pointer; transition:background .15s,transform .1s; margin-top:8px; display:flex; align-items:center; justify-content:center; gap:8px; }
        .btn-login:hover { background:var(--accent-h); }
        .btn-login:active { transform:scale(.98); }
        .btn-login:disabled { opacity:.6; pointer-events:none; }
        .divider { display:flex; justify-content:center; gap:6px; margin-top:28px; }
        .dot { width:6px; height:6px; border-radius:50%; background:var(--border); }
        .dot.a { background:var(--accent); }

        /* Toast (standalone on login page) */
        #toast-container { position:fixed; top:20px; right:20px; z-index:9999; display:flex; flex-direction:column; gap:10px; pointer-events:none; }
        .toast { display:flex; align-items:flex-start; gap:12px; padding:14px 16px 16px; border-radius:12px; background:var(--surface); border:1px solid var(--border); min-width:300px; max-width:360px; box-shadow:0 8px 32px rgba(0,0,0,.45); pointer-events:all; position:relative; overflow:hidden; animation:toastIn .3s cubic-bezier(.2,.8,.4,1); }
        .toast.removing { animation:toastOut .25s ease forwards; }
        @keyframes toastIn { from { transform:translateX(110%); opacity:0; } to { transform:translateX(0); opacity:1; } }
        @keyframes toastOut { from { transform:translateX(0); opacity:1; } to { transform:translateX(110%); opacity:0; } }
        .toast-icon { flex-shrink:0; margin-top:1px; }
        .toast-body { flex:1; }
        .toast-title { font-size:13px; font-weight:700; }
        .toast-msg { font-size:12px; color:var(--muted); margin-top:2px; }
        .toast-x { background:none; border:none; cursor:pointer; color:var(--muted); padding:0; }
        .toast-bar { position:absolute; bottom:0; left:0; height:2.5px; border-radius:0 0 0 12px; animation:toastBar 4s linear forwards; }
        @keyframes toastBar { from { width:100%; } to { width:0%; } }
        .toast-error { border-color:rgba(239,68,68,.3); }
        .toast-error .toast-title { color:var(--danger); }
        .toast-error .toast-icon { color:var(--danger); }
        .toast-error .toast-bar { background:var(--danger); }
        .toast-warning { border-color:rgba(245,158,11,.3); }
        .toast-warning .toast-title { color:var(--warning); }
        .toast-warning .toast-icon { color:var(--warning); }
        .toast-warning .toast-bar { background:var(--warning); }
        .spinner-sm { width:16px; height:16px; border:2px solid rgba(255,255,255,.4); border-top-color:#fff; border-radius:50%; animation:spin .7s linear infinite; display:none; }
        @keyframes spin { to { transform:rotate(360deg); } }
    </style>
</head>
<body>

<div id="toast-container"></div>

<div class="wrap">
    <div class="logo">
        <div class="logo-icon">
            <svg width="28" height="28" fill="none" stroke="#fff" stroke-width="2.2" viewBox="0 0 24 24">
                <path d="M20 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Z"/>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
            </svg>
        </div>
        <h1>InventoryMS</h1>
        <p>Management System</p>
    </div>

    <div class="card">
        <h2>Welcome back</h2>
        <p class="sub">Sign in to your admin account</p>

        <form method="POST" action="{{ route('login.post') }}" id="loginForm">
            @csrf
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}"
                       class="{{ $errors->has('email') ? 'err' : '' }}"
                       placeholder="admin@example.com"
                       autocomplete="email" autofocus>
                @error('email')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       class="{{ $errors->has('password') ? 'err' : '' }}"
                       placeholder="••••••••"
                       autocomplete="current-password">
                @error('password')
                    <div class="field-err">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-login" id="submitBtn">
                <span id="btnText">Sign In</span>
                <div class="spinner-sm" id="btnSpinner"></div>
            </button>
        </form>

        <div class="divider">
            <div class="dot a"></div><div class="dot"></div><div class="dot"></div>
        </div>
    </div>
</div>

<script>
function showToast(message, type, title) {
    const icons = {
        error:   `<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`,
        warning: `<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`,
    };
    const c = document.getElementById('toast-container');
    const t = document.createElement('div');
    t.className = `toast toast-${type}`;
    t.innerHTML = `
        <div class="toast-icon">${icons[type] || ''}</div>
        <div class="toast-body">
            <div class="toast-title">${title}</div>
            <div class="toast-msg">${message}</div>
        </div>
        <button class="toast-x" onclick="this.parentElement.remove()">✕</button>
        <div class="toast-bar"></div>`;
    c.appendChild(t);
    setTimeout(() => { t.classList.add('removing'); setTimeout(() => t.remove(), 260); }, 5000);
}

document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    document.getElementById('btnText').textContent = 'Signing in…';
    document.getElementById('btnSpinner').style.display = 'block';
    btn.disabled = true;
});

// Show toast for login errors (from server redirect-back)
@if($errors->any())
    document.addEventListener('DOMContentLoaded', () => {
        showToast('{{ addslashes($errors->first()) }}', 'error', 'Login Failed');
    });
@endif

// Show toast for page-expired redirect
@if(session('warning'))
    document.addEventListener('DOMContentLoaded', () => {
        showToast('{{ addslashes(session('warning')) }}', 'warning', 'Session Expired');
    });
@endif
@if(request('expired'))
    document.addEventListener('DOMContentLoaded', () => {
        showToast('Your session expired. Please sign in again.', 'warning', 'Session Expired');
    });
@endif
</script>
</body>
</html>
