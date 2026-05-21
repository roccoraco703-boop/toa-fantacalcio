<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <h1 class="h1">La Tua Squadra</h1>
    <div class="text-secondary">Milano FC &middot; Serie A 2025/26</div>
</div>

<!-- Stats -->
<div class="stats-row stagger mb-5">
    <div class="stat-box animate-fade-up">
        <div class="stat-value text-gold">3&deg;</div>
        <div class="stat-label">Classifica</div>
    </div>
    <div class="stat-box animate-fade-up">
        <div class="stat-value">42</div>
        <div class="stat-label">Punti</div>
    </div>
    <div class="stat-box animate-fade-up">
        <div class="stat-value text-green">124</div>
        <div class="stat-label">Budget</div>
    </div>
</div>

<!-- Rosa -->
<div class="card mb-4 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Rosa</div>
        <span class="text-muted">22/25 giocatori</span>
    </div>
    <div class="list-item">
        <div class="list-avatar">P</div>
        <div class="list-content">
            <div class="list-title">Maignan</div>
            <div class="list-subtitle">Portiere &middot; Milan</div>
        </div>
        <div class="list-meta">1</div>
    </div>
    <div class="list-item">
        <div class="list-avatar">D</div>
        <div class="list-content">
            <div class="list-title">Calafiori</div>
            <div class="list-subtitle">Difensore &middot; Bologna</div>
        </div>
        <div class="list-meta">4.5</div>
    </div>
    <div class="list-item">
        <div class="list-avatar">C</div>
        <div class="list-content">
            <div class="list-title">Barella</div>
            <div class="list-subtitle">Centrocampista &middot; Inter</div>
        </div>
        <div class="list-meta">8</div>
    </div>
    <div class="list-item">
        <div class="list-avatar">A</div>
        <div class="list-content">
            <div class="list-title">Lautaro</div>
            <div class="list-subtitle">Attaccante &middot; Inter</div>
        </div>
        <div class="list-meta">12.5</div>
    </div>
</div>

<!-- Formazioni -->
<div class="card mb-5 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Formazioni</div>
    </div>
    <div class="list-item">
        <div class="list-content">
            <div class="list-title">Giornata 7</div>
            <div class="list-subtitle">Consegnata &middot; 3-5-2</div>
        </div>
        <span class="text-green" style="font-size:13px; font-weight:600;">72.5 pts</span>
    </div>
    <div class="list-item">
        <div class="list-content">
            <div class="list-title">Giornata 8</div>
            <div class="list-subtitle">Aperta &middot; Deadline tra 2 giorni</div>
        </div>
        <a href="/lineup" class="btn btn-primary" style="padding:6px 14px; font-size:13px;">Compila</a>
    </div>
</div>

<?= $this->endSection() ?>
