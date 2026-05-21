<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero v1.0 -->
<div class="hero-card mb-5 animate-scale-in" style="background: linear-gradient(135deg, var(--primary) 0%, #8b5cf6 50%, var(--accent) 100%);">
    <img src="/themes/frontend/assets/images/logo.png" alt="TOA Fantacalcio Logo" style="width:110px; height:110px; object-fit:contain; margin-bottom:16px; border-radius:16px; box-shadow:0 4px 20px rgba(0,0,0,0.3);">
    <div class="hero-title">TOA Fantacalcio v1.0</div>
    <div class="hero-subtitle">Il primo CMS italiano per leghe fantacalcio.<br>Gratuito, open-source e pronto per il deploy.</div>
    <div style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap; justify-content:center;">
        <a href="/download" class="btn btn-primary" style="display:inline-flex; align-items:center; gap:8px; padding:12px 28px; font-size:15px; border-radius:10px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Scarica Ora
        </a>
        <a href="/admin" class="btn btn-secondary" style="display:inline-flex; align-items:center; gap:8px; padding:12px 28px; font-size:15px; border-radius:10px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Pannello Admin
        </a>
    </div>
    <div class="text-muted mt-3" style="font-size:12px; opacity:0.8;">Versione 1.0.0 &middot; PHP 8.2+ &middot; Docker Ready</div>
</div>

<!-- Whats New -->
<div class="card mb-4 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Cosa c'e di nuovo</div>
        <span class="badge" style="background:var(--green); color:#fff; padding:2px 8px; border-radius:6px; font-size:11px;">v1.0.0</span>
    </div>
    <div class="list-item">
        <div class="list-avatar" style="background:rgba(99,102,241,0.15); color:var(--primary);">&#9889;</div>
        <div class="list-content">
            <div class="list-title">Realtime Engine</div>
            <div class="list-subtitle">Aggiornamenti live senza refresh</div>
        </div>
    </div>
    <div class="list-item">
        <div class="list-avatar" style="background:rgba(16,185,129,0.15); color:var(--green);">&#128181;</div>
        <div class="list-content">
            <div class="list-title">Aste Live</div>
            <div class="list-subtitle">Timer, rilanci e gestione crediti in tempo reale</div>
        </div>
    </div>
    <div class="list-item">
        <div class="list-avatar" style="background:rgba(245,158,11,0.15); color:var(--gold);">&#128274;</div>
        <div class="list-content">
            <div class="list-title">Sicurezza Enterprise</div>
            <div class="list-subtitle">JWT, rate limiting, brute-force protection</div>
        </div>
    </div>
    <div class="list-item">
        <div class="list-avatar" style="background:rgba(236,72,153,0.15); color:var(--accent);">&#128736;</div>
        <div class="list-content">
            <div class="list-title">Docker Production</div>
            <div class="list-subtitle">Stack completo pronto per il deploy</div>
        </div>
    </div>
</div>

<!-- Why TOA -->
<div class="card mb-4 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Perche scegliere TOA</div>
    </div>
    <div style="padding:16px;">
        <p style="color:var(--text-muted); font-size:14px; line-height:1.6; margin-bottom:16px;">
            TOA Fantacalcio e il primo CMS completo e gratuito pensato per chi gestisce leghe fantacalcio.<br>
            Non serve piu usare fogli Excel o gruppi WhatsApp: tutto e integrato, automatico e in tempo reale.
        </p>
        <div class="stats-row" style="margin-bottom:0;">
            <div class="stat-box" style="flex:1;">
                <div class="stat-value text-primary">15+</div>
                <div class="stat-label">Moduli</div>
            </div>
            <div class="stat-box" style="flex:1;">
                <div class="stat-value text-green">REST</div>
                <div class="stat-label">API v1</div>
            </div>
            <div class="stat-box" style="flex:1;">
                <div class="stat-value text-gold">0&euro;</div>
                <div class="stat-label">Costo</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Demo Stats (mock) -->
<div class="stats-row stagger mb-5">
    <div class="stat-box animate-fade-up">
        <div class="stat-value text-gold">3&deg;</div>
        <div class="stat-label">Posizione</div>
    </div>
    <div class="stat-box animate-fade-up">
        <div class="stat-value">42</div>
        <div class="stat-label">Punti</div>
    </div>
    <div class="stat-box animate-fade-up">
        <div class="stat-value text-green">&euro;124</div>
        <div class="stat-label">Budget</div>
    </div>
</div>

<!-- Live Now -->
<div class="card mb-4 animate-fade-up">
    <div class="card-header">
        <div class="card-title">In Corso</div>
        <span class="live-indicator"><span class="live-dot"></span> LIVE</span>
    </div>
    <div class="match-card">
        <div class="match-team">
            <div class="team-avatar">M</div>
            <div class="team-name">Milano FC</div>
        </div>
        <div class="match-center">
            <div class="match-score">2 - 1</div>
            <div class="match-status">78'</div>
        </div>
        <div class="match-team">
            <div class="team-avatar">R</div>
            <div class="team-name">Roma United</div>
        </div>
    </div>
    <div class="match-card">
        <div class="match-team">
            <div class="team-avatar">N</div>
            <div class="team-name">Napoli City</div>
        </div>
        <div class="match-center">
            <div class="match-score">0 - 0</div>
            <div class="match-status">45'</div>
        </div>
        <div class="match-team">
            <div class="team-avatar">J</div>
            <div class="team-name">Juve Stars</div>
        </div>
    </div>
</div>

<!-- Next Matchday -->
<div class="card mb-4 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Prossima Giornata</div>
        <span class="text-muted">Giornata 8</span>
    </div>
    <div class="list-item">
        <div class="list-avatar">&#9917;</div>
        <div class="list-content">
            <div class="list-title">vs Torino Tigers</div>
            <div class="list-subtitle">Sabato 17 Mag, 15:00</div>
        </div>
        <div class="list-meta">Casa</div>
    </div>
    <div class="list-item">
        <div class="list-avatar">&#128197;</div>
        <div class="list-content">
            <div class="list-title">Deadline formazione</div>
            <div class="list-subtitle">Venerdi 16 Mag, 19:00</div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="card mb-5 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Attivita Recente</div>
    </div>
    <div class="list-item">
        <div class="list-avatar text-green">&#9650;</div>
        <div class="list-content">
            <div class="list-title">Salita in classifica</div>
            <div class="list-subtitle">Da 5&deg; a 3&deg; posto</div>
        </div>
        <div class="list-meta">2h fa</div>
    </div>
    <div class="list-item">
        <div class="list-avatar text-gold">&#9733;</div>
        <div class="list-content">
            <div class="list-title">Gol segnato</div>
            <div class="list-subtitle">Leao (Milan) - 7.5 pts</div>
        </div>
        <div class="list-meta">5h fa</div>
    </div>
</div>

<?= $this->endSection() ?>