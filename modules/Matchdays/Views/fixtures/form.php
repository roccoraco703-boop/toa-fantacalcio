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

    <form action="<?= $fixture ? '/admin/fixtures/update/' . $fixture['id'] : '/admin/fixtures/store' ?>" method="post">
        <?= csrf_field() ?>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1rem;">
            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Giornata ID</label>
                <input type="number" name="matchday_id" value="<?= old('matchday_id', $fixture['matchday_id'] ?? '') ?>" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Squadra Casa ID</label>
                <input type="number" name="home_team_id" value="<?= old('home_team_id', $fixture['home_team_id'] ?? '') ?>" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Squadra Trasferta ID</label>
                <input type="number" name="away_team_id" value="<?= old('away_team_id', $fixture['away_team_id'] ?? '') ?>" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Gol Casa</label>
                <input type="number" name="home_score" value="<?= old('home_score', $fixture['home_score'] ?? 0) ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Gol Trasferta</label>
                <input type="number" name="away_score" value="<?= old('away_score', $fixture['away_score'] ?? 0) ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Stato</label>
                <select name="status" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
                    <option value="scheduled" <?= old('status', $fixture['status'] ?? '') === 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
                    <option value="live" <?= old('status', $fixture['status'] ?? '') === 'live' ? 'selected' : '' ?>>Live</option>
                    <option value="completed" <?= old('status', $fixture['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                </select>
            </div>
        </div>

        <div style="margin-top:1.5rem;">
            <button type="submit"
                style="padding:0.75rem 1.5rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border:none;border-radius:10px;color:#fff;font-weight:600;cursor:pointer;">
                Salva
            </button>
            <a href="/admin/fixtures" style="margin-left:1rem;color:var(--text-muted);text-decoration:none;">Annulla</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
