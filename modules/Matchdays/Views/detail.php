<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<div style="max-width:1200px;margin:0 auto;padding:2rem;">
    <h1 style="font-size:2rem;margin-bottom:0.5rem;">Giornata <?= esc($matchday['number']) ?></h1>
    <p style="color:var(--text-muted);margin-bottom:2rem;">Stato: <?= esc($matchday['status']) ?></p>

    <div style="background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
        <h3 style="font-size:1.1rem;margin-bottom:1rem;">&#9917; Partite</h3>
        <p style="color:#666;">Le partite verranno visualizzate quando il calendario è generato.</p>
    </div>
</div>

<?= $this->endSection() ?>
