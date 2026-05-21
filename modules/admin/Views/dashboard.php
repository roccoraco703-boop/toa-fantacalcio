<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple">&#9917;</div>
        <div>
            <div class="stat-value">42</div>
            <div class="stat-label">Squadre registrate</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">&#128100;</div>
        <div>
            <div class="stat-value">156</div>
            <div class="stat-label">Giocatori attivi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">&#128197;</div>
        <div>
            <div class="stat-value">8</div>
            <div class="stat-label">Giornate giocate</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">&#128293;</div>
        <div>
            <div class="stat-value">1,240</div>
            <div class="stat-label">Fantapunti totali</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Bentornato, Admin!</div>
    </div>
    <p>Il CMS TOA Fantacalcio è operativo. Usa la sidebar per navigare tra le sezioni.</p>
</div>

<?= $this->endSection() ?>