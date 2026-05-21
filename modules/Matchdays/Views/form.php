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

    <form action="<?= $matchday ? '/admin/matchdays/update/' . $matchday['id'] : '/admin/matchdays/store' ?>" method="post">
        <?= csrf_field() ?>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1rem;">
            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Lega ID</label>
                <input type="number" name="league_id" value="<?= old('league_id', $matchday['league_id'] ?? '') ?>" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Numero Giornata</label>
                <input type="number" name="number" value="<?= old('number', $matchday['number'] ?? 1) ?>" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Stato</label>
                <select name="status" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
                    <option value="pending" <?= old('status', $matchday['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="live" <?= old('status', $matchday['status'] ?? '') === 'live' ? 'selected' : '' ?>>Live</option>
                    <option value="completed" <?= old('status', $matchday['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                </select>
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Inizio</label>
                <input type="datetime-local" name="starts_at" value="<?= old('starts_at', $matchday['starts_at'] ?? '') ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Fine</label>
                <input type="datetime-local" name="ends_at" value="<?= old('ends_at', $matchday['ends_at'] ?? '') ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>
        </div>

        <div style="margin-top:1.5rem;">
            <button type="submit"
                style="padding:0.75rem 1.5rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border:none;border-radius:10px;color:#fff;font-weight:600;cursor:pointer;">
                Salva
            </button>
            <a href="/admin/matchdays" style="margin-left:1rem;color:var(--text-muted);text-decoration:none;">Annulla</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
