<?= $this->extend('Modules\Setup\Views\layout') ?>

<?= $this->section('content') ?>

<img src="/themes/frontend/assets/images/logo.png" alt="TOA Fantacalcio Logo" style="width:72px; height:72px; object-fit:contain; margin-bottom:16px; border-radius:14px; box-shadow:0 4px 16px rgba(0,0,0,0.3);">
<h1>Crea Admin</h1>
<div class="subtitle">Crea il primo account amministratore.</div>

<div class="stepbar">
    <div class="step done"></div>
    <div class="step done"></div>
    <div class="step done"></div>
    <div class="step done"></div>
    <div class="step active"></div>
</div>

<?php if (session()->has('error')): ?>
    <div class="alert alert-error"><?= session('error') ?></div>
<?php endif; ?>

<form action="/install/save-admin" method="post">
    <?= csrf_field() ?>
    <label>Username</label>
    <input type="text" name="username" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required minlength="8">

    <label>Conferma Password</label>
    <input type="password" name="confirm_password" required minlength="8">

    <button type="submit" class="btn btn-primary">Crea Admin</button>
</form>

<?= $this->endSection() ?>
