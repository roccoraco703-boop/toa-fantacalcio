<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div class="card-title">Gestione Menu</div>
        <a href="/admin/menus/create" class="nav-item" style="background:var(--primary); color:white; padding:0.5rem 1rem; border-radius:8px; text-decoration:none;">+ Nuovo</a>
    </div>

    <?php if (empty($menus)): ?>
        <p style="color:var(--text-muted);">Nessun menu creato.</p>
    <?php else: ?>
        <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
            <thead>
                <tr style="border-bottom:1px solid var(--dark-lighter);">
                    <th style="text-align:left; padding:0.75rem;">Titolo</th>
                    <th style="text-align:left; padding:0.75rem;">URL</th>
                    <th style="text-align:left; padding:0.75rem;">Posizione</th>
                    <th style="text-align:left; padding:0.75rem;">Ordine</th>
                    <th style="text-align:right; padding:0.75rem;">Azioni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($menus as $menu): ?>
                    <tr style="border-bottom:1px solid var(--dark-lighter);">
                        <td style="padding:0.75rem;"><?= esc($menu['title']) ?></td>
                        <td style="padding:0.75rem;"><?= esc($menu['url']) ?></td>
                        <td style="padding:0.75rem;"><?= esc($menu['position']) ?></td>
                        <td style="padding:0.75rem;"><?= esc($menu['sort_order']) ?></td>
                        <td style="padding:0.75rem; text-align:right;">
                            <a href="/admin/menus/edit/<?= $menu['id'] ?>" style="color:var(--primary); text-decoration:none;">Modifica</a>
                            <a href="/admin/menus/delete/<?= $menu['id'] ?>" style="color:var(--danger); text-decoration:none; margin-left:0.5rem;" onclick="return confirm('Eliminare?')">Elimina</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
