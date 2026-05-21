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

    <form action="<?= $player ? '/admin/players/update/' . $player['id'] : '/admin/players/store' ?>" method="post">
        <?= csrf_field() ?>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1rem;">
            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Nome Giocatore</label>
                <input type="text" name="name" value="<?= old('name', $player['name'] ?? '') ?>" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">External ID</label>
                <input type="text" name="external_id" value="<?= old('external_id', $player['external_id'] ?? '') ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Squadra Reale</label>
                <input type="text" name="team" value="<?= old('team', $player['team'] ?? '') ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Ruolo</label>
                <select name="role" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
                    <option value="P" <?= old('role', $player['role'] ?? 'P') === 'P' ? 'selected' : '' ?>>P - Portiere</option>
                    <option value="D" <?= old('role', $player['role'] ?? '') === 'D' ? 'selected' : '' ?>>D - Difensore</option>
                    <option value="C" <?= old('role', $player['role'] ?? '') === 'C' ? 'selected' : '' ?>>C - Centrocampista</option>
                    <option value="A" <?= old('role', $player['role'] ?? '') === 'A' ? 'selected' : '' ?>>A - Attaccante</option>
                </select>
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Prezzo</label>
                <input type="number" name="price" value="<?= old('price', $player['price'] ?? 0) ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Photo URL</label>
                <input type="text" name="photo" value="<?= old('photo', $player['photo'] ?? '') ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div style="display:flex;align-items:center;gap:0.5rem;margin-top:1.5rem;">
                <input type="checkbox" name="injured" value="1" <?= old('injured', $player['injured'] ?? 0) ? 'checked' : '' ?>
                    style="width:18px;height:18px;accent-color:var(--danger);">
                <label style="font-size:0.85rem;color:var(--text-muted);">Infortunato</label>
            </div>
        </div>

        <div style="margin-top:1.5rem;">
            <button type="submit"
                style="padding:0.75rem 1.5rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border:none;border-radius:10px;color:#fff;font-weight:600;cursor:pointer;">
                Salva
            </button>
            <a href="/admin/players" style="margin-left:1rem;color:var(--text-muted);text-decoration:none;">Annulla</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
