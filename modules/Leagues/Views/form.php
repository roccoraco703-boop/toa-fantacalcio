<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <div class="card-title"><?= $title ?></div>
    </div>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div style="background:rgba(239,68,68,0.15);color:var(--danger);padding:0.75rem 1rem;border-radius:10px;margin-bottom:1rem;">
            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                <div><?= $error ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="<?= $league ? '/admin/leagues/update/' . $league['id'] : '/admin/leagues/store' ?>" method="post">
        <?= csrf_field() ?>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1rem;">
            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Nome Lega</label>
                <input type="text" name="name" value="<?= old('name', $league['name'] ?? '') ?>" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Stagione</label>
                <input type="text" name="season" value="<?= old('season', $league['season'] ?? '2025-26') ?>" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Stato</label>
                <select name="status" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
                    <option value="draft" <?= old('status', $league['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Bozza</option>
                    <option value="active" <?= old('status', $league['status'] ?? '') === 'active' ? 'selected' : '' ?>>Attiva</option>
                    <option value="closed" <?= old('status', $league['status'] ?? '') === 'closed' ? 'selected' : '' ?>>Chiusa</option>
                </select>
            </div>
        </div>

        <div style="margin-top:1rem;">
            <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Regolamento</label>
            <textarea name="rules" rows="6"
                style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);resize:vertical;"><?= old('rules', $league['rules'] ?? '') ?></textarea>
        </div>

        <div style="margin-top:1.5rem;">
            <button type="submit"
                style="padding:0.75rem 1.5rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border:none;border-radius:10px;color:#fff;font-weight:600;cursor:pointer;">
                Salva
            </button>
            <a href="/admin/leagues" style="margin-left:1rem;color:var(--text-muted);text-decoration:none;">Annulla</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
