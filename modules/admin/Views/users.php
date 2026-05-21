<?= $this->extend('themes/admin/layout') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div class="card-title">Utenti</div>
        <a href="/admin/users/create" class="nav-item" style="background:var(--primary); color:white; padding:0.5rem 1rem; border-radius:8px; text-decoration:none;">+ Nuovo</a>
    </div>
    <?php if (empty($users)): ?>
        <p style="color:var(--text-muted);">Nessun utente.</p>
    <?php else: ?>
        <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
            <thead>
                <tr style="border-bottom:1px solid var(--dark-lighter);">
                    <th style="text-align:left; padding:0.75rem;">ID</th>
                    <th style="text-align:left; padding:0.75rem;">Username</th>
                    <th style="text-align:left; padding:0.75rem;">Email</th>
                    <th style="text-align:right; padding:0.75rem;">Azioni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr style="border-bottom:1px solid var(--dark-lighter);">
                        <td style="padding:0.75rem;"><?= $u->id ?? $u['id'] ?></td>
                        <td style="padding:0.75rem;"><?= esc($u->username ?? $u['username'] ?? '-') ?></td>
                        <td style="padding:0.75rem;"><?= esc($u->email ?? $u['email'] ?? '-') ?></td>
                        <td style="padding:0.75rem; text-align:right;">
                            <a href="/admin/users/edit/<?= $u->id ?? $u['id'] ?>" style="color:var(--primary); text-decoration:none;">Modifica</a>
                            <a href="/admin/users/delete/<?= $u->id ?? $u['id'] ?>" style="color:var(--danger); text-decoration:none; margin-left:0.5rem;" onclick="return confirm('Eliminare?')">Elimina</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
