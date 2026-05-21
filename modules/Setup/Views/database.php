<?= $this->extend('Modules\Setup\Views\layout') ?>

<?= $this->section('content') ?>

<img src="/themes/frontend/assets/images/logo.png" alt="TOA Fantacalcio Logo" style="width:72px; height:72px; object-fit:contain; margin-bottom:16px; border-radius:14px; box-shadow:0 4px 16px rgba(0,0,0,0.3);">
<h1>Configurazione Database</h1>
<div class="subtitle">Inserisci i dati di connessione al database MySQL.</div>

<div class="stepbar">
    <div class="step done"></div>
    <div class="step done"></div>
    <div class="step active"></div>
    <div class="step"></div>
    <div class="step"></div>
</div>

<?php if (session()->has('error')): ?>
    <div class="alert alert-error"><?= session('error') ?></div>
<?php endif; ?>

<form action="/install/save-database" method="post">
    <?= csrf_field() ?>
    <label>Host</label>
    <input type="text" name="hostname" value="localhost" required>

    <label>Porta</label>
    <input type="number" name="port" value="3306" required>

    <label>Nome Database</label>
    <input type="text" name="database" value="toa_fantacalcio" required>

    <label>Username</label>
    <input type="text" name="username" value="root" required>

    <label>Password</label>
    <input type="password" name="password" value="">

    <label>Prefisso Tabelle</label>
    <input type="text" name="prefix" value="">

    <button type="submit" class="btn btn-primary">Test e Salva</button>
</form>

<?= $this->endSection() ?>
