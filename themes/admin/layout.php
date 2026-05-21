<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'TOA Admin' ?></title>
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed: 70px;
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #10b981;
            --dark: #0f172a;
            --dark-light: #1e293b;
            --dark-lighter: #334155;
            --text: #f1f5f9;
            --text-muted: #94a3b8;
            --danger: #ef4444;
            --warning: #f59e0b;
            --success: #22c55e;
            --gold: #fbbf24;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--dark);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--dark-light) 0%, var(--dark) 100%);
            border-right: 1px solid var(--dark-lighter);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            transition: width 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--dark-lighter);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-header .logo {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 1.2rem;
        }

        .sidebar-header h1 {
            font-size: 1.1rem; font-weight: 600;
            background: linear-gradient(90deg, var(--text), var(--gold));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        .sidebar-nav {
            flex: 1; padding: 1rem 0; overflow-y: auto;
        }

        .nav-section {
            padding: 0 1rem; margin-bottom: 1.5rem;
        }

        .nav-section-title {
            font-size: 0.7rem; text-transform: uppercase;
            letter-spacing: 0.1em; color: var(--text-muted);
            margin-bottom: 0.5rem; padding-left: 0.75rem;
        }

        .nav-item {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.75rem 1rem; margin-bottom: 0.25rem;
            border-radius: 10px; color: var(--text-muted);
            text-decoration: none; font-size: 0.9rem;
            transition: all 0.2s;
            cursor: pointer;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(99, 102, 241, 0.15);
            color: var(--text);
        }

        .nav-item.active { border-left: 3px solid var(--primary); }

        .nav-item .icon {
            width: 24px; text-align: center;
            font-size: 1rem;
        }

        .sidebar-footer {
            padding: 1rem; border-top: 1px solid var(--dark-lighter);
        }

        .user-card {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.75rem; border-radius: 10px;
            background: var(--dark-lighter);
        }

        .user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%; display: flex;
            align-items: center; justify-content: center;
            font-weight: 600; font-size: 0.85rem;
        }

        .user-info { flex: 1; }
        .user-name { font-size: 0.85rem; font-weight: 500; }
        .user-role { font-size: 0.75rem; color: var(--text-muted); }

        /* MAIN */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            flex: 1; display: flex; flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            height: 64px;
            background: var(--dark-light);
            border-bottom: 1px solid var(--dark-lighter);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky; top: 0; z-index: 100;
        }

        .topbar-left { display: flex; align-items: center; gap: 1rem; }

        .breadcrumb {
            font-size: 0.9rem; color: var(--text-muted);
        }

        .breadcrumb span { color: var(--text); font-weight: 500; }

        .topbar-right {
            display: flex; align-items: center; gap: 1rem;
        }

        .topbar-btn {
            width: 40px; height: 40px;
            border-radius: 10px; background: var(--dark-lighter);
            border: none; color: var(--text-muted);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.2s;
        }

        .topbar-btn:hover {
            background: var(--primary); color: var(--text);
        }

        .notification-badge {
            position: absolute; top: 8px; right: 8px;
            width: 8px; height: 8px; background: var(--danger);
            border-radius: 50%;
        }

        .main-content {
            flex: 1; padding: 1.5rem;
            background: var(--dark);
        }

        /* CARDS */
        .card {
            background: var(--dark-light);
            border: 1px solid var(--dark-lighter);
            border-radius: 16px; padding: 1.5rem;
        }

        .card-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1rem; font-weight: 600;
        }

        /* STATS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem; margin-bottom: 1.5rem;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--dark-light), var(--dark));
            border: 1px solid var(--dark-lighter);
            border-radius: 16px; padding: 1.5rem;
            display: flex; align-items: center; gap: 1rem;
        }

        .stat-icon {
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }

        .stat-icon.purple { background: rgba(99, 102, 241, 0.2); color: var(--primary); }
        .stat-icon.green { background: rgba(16, 185, 129, 0.2); color: var(--secondary); }
        .stat-icon.orange { background: rgba(245, 158, 11, 0.2); color: var(--warning); }
        .stat-icon.red { background: rgba(239, 68, 68, 0.2); color: var(--danger); }

        .stat-value { font-size: 1.5rem; font-weight: 700; }
        .stat-label { font-size: 0.85rem; color: var(--text-muted); }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .sidebar { width: var(--sidebar-collapsed); }
            .sidebar-header h1, .nav-item span, .nav-section-title,
            .user-info { display: none; }
            .main-wrapper { margin-left: var(--sidebar-collapsed); }
            .nav-item { justify-content: center; padding: 0.75rem; }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
            }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">T</div>
            <h1>TOA Admin</h1>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Principale</div>
                <a href="/admin" class="nav-item active">
                    <span class="icon">&#9679;</span>
                    <span>Dashboard</span>
                </a>
                <a href="/admin/settings" class="nav-item">
                    <span class="icon">&#9881;</span>
                    <span>Impostazioni</span>
                </a>
                <a href="/admin/menus" class="nav-item">
                    <span class="icon">&#9776;</span>
                    <span>Menu</span>
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Fantacalcio</div>
                <a href="/admin/leagues" class="nav-item">
                    <span class="icon">&#9917;</span>
                    <span>Leghe</span>
                </a>
                <a href="/admin/teams" class="nav-item">
                    <span class="icon">&#127944;</span>
                    <span>Squadre</span>
                </a>
                <a href="/admin/players" class="nav-item">
                    <span class="icon">&#128170;</span>
                    <span>Giocatori</span>
                </a>
                <a href="/admin/matchdays" class="nav-item">
                    <span class="icon">&#128197;</span>
                    <span>Giornate</span>
                </a>
                <a href="/admin/fixtures" class="nav-item">
                    <span class="icon">&#9917;</span>
                    <span>Partite</span>
                </a>
                <a href="/admin/lineups" class="nav-item">
                    <span class="icon">&#128221;</span>
                    <span>Formazioni</span>
                </a>
                <a href="/admin/standings" class="nav-item">
                    <span class="icon">&#127942;</span>
                    <span>Classifica</span>
                </a>
                <a href="/admin/transfers" class="nav-item">
                    <span class="icon">&#128260;</span>
                    <span>Trasferimenti</span>
                </a>
                <a href="/admin/auctions" class="nav-item">
                    <span class="icon">&#128176;</span>
                    <span>Aste</span>
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Gestione</div>
                <a href="/admin/seasons" class="nav-item">
                    <span class="icon">&#128197;</span>
                    <span>Stagioni</span>
                </a>
                <a href="/admin/users" class="nav-item">
                    <span class="icon">&#128100;</span>
                    <span>Utenti</span>
                </a>
                <a href="/admin/modules" class="nav-item">
                    <span class="icon">&#128230;</span>
                    <span>Moduli</span>
                </a>
                <a href="/admin/media" class="nav-item">
                    <span class="icon">&#128248;</span>
                    <span>Media</span>
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">A</div>
                <div class="user-info">
                    <div class="user-name">Admin</div>
                    <div class="user-role">Super Admin</div>
                </div>
            </div>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <div class="breadcrumb">Admin / <span><?= $title ?? 'Dashboard' ?></span></div>
            </div>
            <div class="topbar-right">
                <button class="topbar-btn" style="position:relative;">
                    &#128276;
                    <span class="notification-badge"></span>
                </button>
                <button class="topbar-btn">&#9881;</button>
            </div>
        </header>

        <main class="main-content">
            <?= $this->renderSection('content') ?>
        </main>
    </div>

</body>
</html>