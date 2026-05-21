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

    <form action="<?= $season ? '/admin/seasons/update/' . $season['id'] : '/admin/seasons/store' ?>" method="post">
        <?= csrf_field() ?>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1rem;">
            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Nome Stagione</label>
                <input type="text" name="name" value="<?= old('name', $season['name'] ?? '') ?>" required
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Inizio</label>
                <input type="datetime-local" name="starts_at" value="<?= old('starts_at', $season['starts_at'] ?? '') ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Fine</label>
                <input type="datetime-local" name="ends_at" value="<?= old('ends_at', $season['ends_at'] ?? '') ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div style="display:flex;align-items:center;gap:0.5rem;margin-top:1.5rem;">
                <input type="checkbox" name="active" value="1" <?= old('active', $season['active'] ?? 0) ? 'checked' : '' ?>
                    style="width:18px;height:18px;accent-color:var(--success);">
                <label style="font-size:0.85rem;color:var(--text-muted);">Stagione attiva</label>
            </div>
        </div>

        <div style="margin-top:1.5rem;">
            <button type="submit"
                style="padding:0.75rem 1.5rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border:none;border-radius:10px;color:#fff;font-weight:600;cursor:pointer;">
                Salva
            </button>
            <a href="/admin/seasons" style="margin-left:1rem;color:var(--text-muted);text-decoration:none;">Annulla</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
