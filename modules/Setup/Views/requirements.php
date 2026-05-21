<?= $this->extend('Modules\Setup\Views\layout') ?>

<?= $this->section('content') ?>

<img src="/themes/frontend/assets/images/logo.png" alt="TOA Fantacalcio Logo" style="width:72px; height:72px; object-fit:contain; margin-bottom:16px; border-radius:14px; box-shadow:0 4px 16px rgba(0,0,0,0.3);">
<h1>Requisiti Server</h1>
<div class="subtitle">Verifica che il server soddisfi tutti i requisiti.</div>

<div class="stepbar">
    <div class="step done"></div>
    <div class="step active"></div>
    <div class="step"></div>
    <div class="step"></div>
    <div class="step"></div>
</div>

<div class="check-list">
    <?php foreach ($checks as $check): ?>
    <div class="check-item">
        <span class="check-icon <?= $check['status'] ? 'check-pass' : 'check-fail' ?>">
            <?= $check['status'] ? '&#10003;' : '&#10007;' ?>
        </span>
        <span><?= esc($check['label']) ?></span>
        <?php if (isset($check['value'])): ?>
            <span style="margin-left:auto; color:var(--text-muted); font-size:12px;"><?= esc($check['value']) ?></span>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<?php if ($passed): ?>
    <a href="/install/database" class="btn btn-primary">Continua</a>
<?php else: ?>
    <div class="alert alert-error">Correggi gli errori sopra e aggiorna la pagina.</div>
    <button class="btn btn-secondary" onclick="location.reload()">Ricontrolla</button>
<?php endif; ?>

<?= $this->endSection() ?>
