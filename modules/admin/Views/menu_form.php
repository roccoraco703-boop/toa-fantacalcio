<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="card" style="max-width:600px;">
    <div class="card-header">
        <div class="card-title"><?= esc($title) ?></div>
    </div>

    <form method="post" action="<?= isset($menu) ? '/admin/menus/update/' . $menu['id'] : '/admin/menus/store' ?>">
        <?= csrf_field() ?>

        <div style="margin-bottom:1rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.25rem;">Titolo</label>
            <input type="text" name="title" value="<?= esc($menu['title'] ?? '') ?>" required
                style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid var(--dark-lighter); background:var(--dark); color:var(--text);">
        </div>

        <div style="margin-bottom:1rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.25rem;">URL</label>
            <input type="text" name="url" value="<?= esc($menu['url'] ?? '') ?>" required
                style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid var(--dark-lighter); background:var(--dark); color:var(--text);">
        </div>

        <div style="margin-bottom:1rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.25rem;">Posizione</label>
            <input type="text" name="position" value="<?= esc($menu['position'] ?? 'header') ?>"
                style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid var(--dark-lighter); background:var(--dark); color:var(--text);">
        </div>

        <div style="margin-bottom:1rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.25rem;">Ordine</label>
            <input type="number" name="sort_order" value="<?= esc($menu['sort_order'] ?? 0) ?>"
                style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid var(--dark-lighter); background:var(--dark); color:var(--text);">
        </div>

        <div style="display:flex; gap:0.5rem;">
            <button type="submit" style="background:var(--primary); color:white; border:none; padding:0.75rem 1.5rem; border-radius:8px; cursor:pointer; font-weight:500;">
                Salva
            </button>
            <a href="/admin/menus" style="background:var(--dark-lighter); color:var(--text); text-decoration:none; padding:0.75rem 1.5rem; border-radius:8px;">
                Annulla
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
