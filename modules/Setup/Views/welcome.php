<?= $this->extend('Modules\Setup\Views\layout') ?>

<?= $this->section('content') ?>

<img src="/themes/frontend/assets/images/logo.png" alt="TOA Fantacalcio Logo" style="width:90px; height:90px; object-fit:contain; margin-bottom:20px; border-radius:16px; box-shadow:0 4px 20px rgba(0,0,0,0.3);">
<h1>Installazione TOA Fantacalcio</h1>
<div class="subtitle">Benvenuto nella procedura di installazione. Ti guideremo passo dopo passo.</div>

<div class="stepbar">
    <div class="step active"></div>
    <div class="step"></div>
    <div class="step"></div>
    <div class="step"></div>
    <div class="step"></div>
</div>

<a href="/install/requirements" class="btn btn-primary">Inizia Installazione</a>

<?= $this->endSection() ?>
