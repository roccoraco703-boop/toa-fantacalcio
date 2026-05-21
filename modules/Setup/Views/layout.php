<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installazione TOA Fantacalcio</title>
    <style>
        :root {
            --bg: #0a0e17; --bg-elevated: #111827; --border: #2d3a52;
            --text: #f1f5f9; --text-muted: #94a3b8; --accent: #6366f1;
            --green: #22c55e; --red: #ef4444;
            --radius: 16px; --radius-sm: 12px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg); color: var(--text);
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            padding: 24px;
        }
        .installer-box {
            background: var(--bg-elevated); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 40px; width: 100%; max-width: 520px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        }
        .installer-logo {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--accent), #4f46e5);
            border-radius: 16px; display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 22px; color: white; margin-bottom: 24px;
        }
        h1 { font-size: 22px; font-weight: 700; margin-bottom: 8px; }
        .subtitle { color: var(--text-muted); font-size: 15px; margin-bottom: 32px; }
        .stepbar { display: flex; gap: 8px; margin-bottom: 32px; }
        .step { flex:1; height: 4px; background: var(--border); border-radius: 2px; }
        .step.done { background: var(--green); }
        .step.active { background: var(--accent); }
        label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text-muted); }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"] {
            width: 100%; padding: 12px 14px; background: var(--bg);
            border: 1px solid var(--border); border-radius: var(--radius-sm);
            color: var(--text); font-size: 14px; margin-bottom: 16px;
        }
        input:focus { outline: none; border-color: var(--accent); }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 14px 24px; border-radius: var(--radius-sm); font-size: 15px; font-weight: 600;
            border: none; cursor: pointer; text-decoration: none; width: 100%;
        }
        .btn-primary { background: var(--accent); color: white; }
        .btn-primary:hover { opacity: 0.9; }
        .btn-secondary { background: var(--border); color: var(--text); }
        .check-list { margin-bottom: 24px; }
        .check-item {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 14px;
        }
        .check-icon { font-size: 16px; width: 20px; text-align: center; }
        .check-pass { color: var(--green); }
        .check-fail { color: var(--red); }
        .alert {
            padding: 12px 16px; border-radius: var(--radius-sm); font-size: 14px; margin-bottom: 20px;
        }
        .alert-error { background: rgba(239,68,68,0.1); color: var(--red); border: 1px solid rgba(239,68,68,0.2); }
        .alert-success { background: rgba(34,197,94,0.1); color: var(--green); border: 1px solid rgba(34,197,94,0.2); }
        .finish-icon { font-size: 64px; text-align: center; margin-bottom: 16px; }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="installer-box">
        <?= $this->renderSection('content') ?>
    </div>
</body>
</html>
