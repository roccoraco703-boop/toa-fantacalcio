<!DOCTYPE html>
<html lang="it" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= esc($title ?? 'TOA Fantacalcio') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/themes/frontend/assets/css/fantasy.css?v=1">
</head>
<body>

    <!-- Mobile Header -->
    <header class="app-header">
        <a href="/" class="app-logo">
            <img src="/themes/frontend/assets/images/logo.png" alt="TOA" style="width:32px; height:32px; object-fit:contain; border-radius:8px;">
            <span class="logo-text">TOA</span>
        </a>
        <div class="header-actions">
            <button class="btn-icon" id="notifBtn" aria-label="Notifiche">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="badge" id="notifBadge" style="display:none">0</span>
            </button>
            <button class="btn-icon menu-toggle" id="menuToggle" aria-label="Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bottom-nav" id="bottomNav">
        <a href="/" class="nav-item <?= ($activeNav ?? '') === 'home' ? 'active' : '' ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Home</span>
        </a>
        <a href="/dashboard" class="nav-item <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            <span>Squadra</span>
        </a>
        <a href="/live" class="nav-item <?= ($activeNav ?? '') === 'live' ? 'active' : '' ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
            <span>Live</span>
        </a>
        <a href="/standings" class="nav-item <?= ($activeNav ?? '') === 'standings' ? 'active' : '' ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-1.02 1.21C7.54 18.56 6.58 19.56 6 21"/><path d="M14 14.66V17c0 .55.47.98 1.02 1.21C16.46 18.56 17.42 19.56 18 21"/></svg>
            <span>Classifica</span>
        </a>
        <a href="/auction" class="nav-item <?= ($activeNav ?? '') === 'auction' ? 'active' : '' ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4"/><path d="m16.2 7.8 2.9-2.9"/><path d="M18 12h4"/><path d="m16.2 16.2 2.9 2.9"/><path d="M12 18v4"/><path d="m4.9 19.1 2.9-2.9"/><path d="M2 12h4"/><path d="m4.9 4.9 2.9 2.9"/></svg>
            <span>Asta</span>
        </a>
        <?php if (env('cms.downloadEnabled', 'true') === 'true'): ?>
        <a href="/download" class="nav-item <?= ($activeNav ?? '') === 'download' ? 'active' : '' ?>" style="color:var(--accent);">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            <span>Download</span>
        </a>
        <?php endif; ?>
    </nav>

    <!-- Main Content -->
    <main class="app-main">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- User Menu Dropdown -->
    <div class="menu-dropdown" id="menuDropdown" style="display:none; position:fixed; top:56px; right:12px; background:var(--bg-elevated); border:1px solid var(--border); border-radius:12px; padding:8px; min-width:180px; z-index:999; box-shadow:0 8px 32px rgba(0,0,0,0.4);">
        <?php if (function_exists('auth') && auth()->loggedIn()): ?>
            <a href="/dashboard" class="menu-item">La mia squadra</a>
            <?php if (auth()->user()->inGroup('admin', 'superadmin')): ?>
                <a href="/admin" class="menu-item">Pannello Admin</a>
            <?php endif; ?>
            <a href="/settings" class="menu-item">Impostazioni</a>
            <hr style="border:0; border-top:1px solid var(--border); margin:6px 0;">
            <a href="/logout" class="menu-item" style="color:var(--red)">Logout</a>
        <?php else: ?>
            <a href="/login" class="menu-item">Accedi</a>
            <a href="/register" class="menu-item">Registrati</a>
            <?php if (env('cms.downloadEnabled', 'true') === 'true'): ?>
            <a href="/download" class="menu-item" style="color:var(--accent);">&#128229; Scarica CMS</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <style>
        .menu-dropdown .menu-item { display:block; padding:10px 14px; color:var(--text); text-decoration:none; font-size:14px; border-radius:8px; }
        .menu-dropdown .menu-item:hover { background:rgba(99,102,241,0.15); }
    </style>

    <script src="/themes/frontend/assets/js/realtime.js?v=1"></script>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const menuDropdown = document.getElementById('menuDropdown');
        menuToggle?.addEventListener('click', (e) => {
            e.stopPropagation();
            menuDropdown.style.display = menuDropdown.style.display === 'none' ? 'block' : 'none';
        });
        document.addEventListener('click', () => { menuDropdown.style.display = 'none'; });
    </script>
</body>
</html>