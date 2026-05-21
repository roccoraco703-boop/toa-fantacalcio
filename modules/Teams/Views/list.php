<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<section style="max-width:1200px;margin:3rem auto;padding:0 2rem;">
    <h1 style="font-size:2rem;font-weight:700;color:#2D0A15;margin-bottom:1.5rem;"><?= esc($title) ?></h1>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;">
        <?php foreach ($teams as $team) : ?>
            <a href="/team/<?= esc($team['slug'] ?? $team['id']) ?>" style="text-decoration:none;">
                <div style="background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 4px 20px rgba(0,0,0,0.08);text-align:center;">
                    <?php if ($team['logo']) : ?>
                        <img src="<?= esc($team['logo']) ?>" style="width:60px;height:60px;border-radius:50%;object-fit:cover;margin-bottom:0.75rem;">
                    <?php else : ?>
                        <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#C0392B,#F39C12);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.5rem;font-weight:700;margin:0 auto 0.75rem;">
                            <?= strtoupper(substr($team['name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <div style="font-size:1rem;font-weight:700;color:#2D0A15;"><?= esc($team['name']) ?></div>
                    <div style="font-size:0.85rem;color:#64748b;">Punti: <?= esc($team['points'] ?? 0) ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?= $this->endSection() ?>
