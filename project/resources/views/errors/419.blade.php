<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Expired — InventoryMS</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --bg:#0f1117; --surface:#1a1d27; --border:#2e3252; --accent:#6c63ff; --text:#e8eaf6; --muted:#8b90b8; --warning:#f59e0b; }
        body { font-family:'Segoe UI',system-ui,sans-serif; background:var(--bg); color:var(--text); min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .wrap { text-align:center; max-width:400px; padding:24px; }
        .icon { width:72px; height:72px; border-radius:50%; background:rgba(245,158,11,.12); border:1px solid rgba(245,158,11,.3); display:inline-flex; align-items:center; justify-content:center; margin-bottom:24px; color:var(--warning); }
        h1 { font-size:22px; font-weight:700; margin-bottom:10px; }
        p { font-size:14px; color:var(--muted); line-height:1.6; margin-bottom:28px; }
        .countdown { font-size:13px; color:var(--muted); margin-bottom:20px; }
        .countdown span { color:var(--warning); font-weight:700; }
        .btn { display:inline-flex; align-items:center; gap:8px; padding:11px 24px; background:var(--accent); color:#fff; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600; border:none; cursor:pointer; }
        .btn:hover { opacity:.9; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="icon">
            <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
        </div>
        <h1>Session Expired</h1>
        <p>Your session has timed out due to inactivity.<br>Please sign in again to continue.</p>
        <p class="countdown">Redirecting in <span id="sec">5</span> seconds…</p>
        <a href="/login" class="btn">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                <polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
            Return to Login
        </a>
    </div>
    <script>
        let s = 5;
        const el = document.getElementById('sec');
        const t = setInterval(() => {
            el.textContent = --s;
            if (s <= 0) { clearInterval(t); window.location.href = '/login?expired=1'; }
        }, 1000);
    </script>
</body>
</html>
