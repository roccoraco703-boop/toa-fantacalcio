<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<section style="max-width:1200px;margin:3rem auto;padding:0 2rem;">
    <h1 style="font-size:2rem;font-weight:700;color:#2D0A15;margin-bottom:1.5rem;"><?= esc($title) ?></h1>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem;">
        <?php foreach ($leagues as $league) : ?>
            <a href="/league/<?= esc($league['slug']) ?>" style="text-decoration:none;">
                <div style="background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    <div style="font-size:1.1rem;font-weight:700;color:#2D0A15;margin-bottom:0.5rem;"><?= esc($league['name']) ?></div>
                    <div style="font-size:0.85rem;color:#64748b;">Stagione: <?= esc($league['season'] ?? '-') ?> &middot; Stato: <?= esc($league['status']) ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?= $this->endSection() ?>
