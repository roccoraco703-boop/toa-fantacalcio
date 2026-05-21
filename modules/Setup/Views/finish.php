<?= $this->extend('Modules\Setup\Views\layout') ?>

<?= $this->section('content') ?>

<img src="/themes/frontend/assets/images/logo.png" alt="TOA Fantacalcio Logo" style="width:90px; height:90px; object-fit:contain; margin:0 auto 16px; display:block; border-radius:16px; box-shadow:0 4px 20px rgba(0,0,0,0.3);">
<h1 style="text-align:center;">Installazione Completata!</h1>
<div class="subtitle" style="text-align:center;">TOA Fantacalcio e pronto all'uso.</div>

<div class="stepbar">
    <div class="step done"></div>
    <div class="step done"></div>
    <div class="step done"></div>
    <div class="step done"></div>
    <div class="step done"></div>
</div>

<div class="alert alert-success" style="text-align:center;">
    Ricorda di cancellare la cartella <strong>installer/</strong> in produzione per maggiore sicurezza.
</div>

<div style="display:flex; gap:12px; margin-top:8px;">
    <a href="/login" class="btn btn-primary">Login Admin</a>
    <a href="/" class="btn btn-secondary">Vai al Sito</a>
</div>

<?= $this->endSection() ?>
