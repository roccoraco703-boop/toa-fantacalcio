<?= $this->extend('themes/admin/layout') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div class="card-title">Media</div>
    </div>
    <form method="post" action="/admin/media/upload" enctype="multipart/form-data" style="margin-bottom:1rem;">
        <?= csrf_field() ?>
        <div style="display:flex; gap:0.5rem; align-items:center;">
            <input type="file" name="media" required style="color:var(--text);">
            <button type="submit" style="background:var(--primary); color:white; border:none; padding:0.5rem 1rem; border-radius:8px; cursor:pointer;">Carica</button>
        </div>
    </form>
    <?php if (empty($files)): ?>
        <p style="color:var(--text-muted);">Nessun file caricato.</p>
    <?php else: ?>
        <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
            <thead>
                <tr style="border-bottom:1px solid var(--dark-lighter);">
                    <th style="text-align:left; padding:0.75rem;">Nome file</th>
                    <th style="text-align:right; padding:0.75rem;">Azioni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($files as $f): ?>
                    <tr style="border-bottom:1px solid var(--dark-lighter);">
                        <td style="padding:0.75rem;"><?= esc($f) ?></td>
                        <td style="padding:0.75rem; text-align:right;">
                            <a href="/admin/media/delete/<?= urlencode($f) ?>" style="color:var(--danger); text-decoration:none;" onclick="return confirm('Eliminare?')">Elimina</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
