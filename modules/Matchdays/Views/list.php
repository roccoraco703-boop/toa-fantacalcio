<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<section style="max-width:1200px;margin:3rem auto;padding:0 2rem 4rem;">
    <h1 style="font-size:2rem;font-weight:700;color:#2D0A15;margin-bottom:1.5rem;"><?= esc($title) ?></h1>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;">
        <?php foreach ($matchdays as $matchday) : ?>
            <a href="/matchday/<?= esc($matchday['slug'] ?? $matchday['id']) ?>" style="text-decoration:none;">
                <div style="background:#fff;border-radius:12px;padding:1rem;box-shadow:0 2px 10px rgba(0,0,0,0.06);border-left:4px solid <?= $matchday['status'] === 'completed' ? '#22c55e' : ($matchday['status'] === 'live' ? '#f59e0b' : '#C0392B') ?>;">
                    <div style="font-size:1rem;font-weight:700;color:#2D0A15;">Giornata <?= esc($matchday['number']) ?></div>
                    <div style="font-size:0.8rem;color:#64748b;margin-top:0.25rem;">Stato: <?= esc($matchday['status']) ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?= $this->endSection() ?>
