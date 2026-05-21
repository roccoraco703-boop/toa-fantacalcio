<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<div style="max-width:1200px;margin:0 auto;padding:2rem;">
    <div style="display:flex;align-items:center;gap:1.5rem;margin-bottom:2rem;">
        <?php if ($team['logo']) : ?>
            <img src="<?= esc($team['logo']) ?>" style="width:80px;height:80px;border-radius:50%;object-fit:cover;">
        <?php else : ?>
            <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#C0392B,#F39C12);display:flex;align-items:center;justify-content:center;color:#fff;font-size:2rem;font-weight:700;">
                <?= strtoupper(substr($team['name'], 0, 1)) ?>
            </div>
        <?php endif; ?>
        <div>
            <h1 style="font-size:2rem;margin-bottom:0.25rem;"><?= esc($team['name']) ?></h1>
            <p style="color:var(--text-muted);">Budget rimanente: <?= esc($team['budget_remaining']) ?> &middot; Punti: <?= esc($team['points']) ?></p>
        </div>
    </div>

    <div style="background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
        <h3 style="font-size:1.1rem;margin-bottom:1rem;">&#9917; Rosa</h3>
        <p style="color:#666;">La rosa sarà visibile dopo l'asta iniziale.</p>
    </div>
</div>

<?= $this->endSection() ?>
