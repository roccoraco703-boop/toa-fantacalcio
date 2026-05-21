<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Leghe</div>
        <a href="/admin/leagues/create"
           style="padding:0.5rem 1rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:8px;color:#fff;text-decoration:none;font-size:0.85rem;">
            + Nuova Lega
        </a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div style="background:rgba(34,197,94,0.15);color:var(--success);padding:0.75rem 1rem;border-radius:10px;margin-bottom:1rem;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Nome</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Stagione</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Stato</th>
                <th style="width:120px;"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($leagues as $league) : ?>
                <tr style="border-bottom:1px solid var(--dark-lighter);">
                    <td style="padding:0.75rem;color:var(--text);font-size:0.9rem;"><?= esc($league['name']) ?></td>
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($league['season']) ?></td>
                    <td style="padding:0.75rem;">
                        <span style="padding:0.25rem 0.75rem;border-radius:20px;font-size:0.75rem;text-transform:uppercase;
                            <?= $league['status'] === 'active' ? 'background:rgba(34,197,94,0.2);color:var(--success);' : '' ?>
                            <?= $league['status'] === 'draft' ? 'background:rgba(245,158,11,0.2);color:var(--warning);' : '' ?>
                            <?= $league['status'] === 'closed' ? 'background:rgba(239,68,68,0.2);color:var(--danger);' : '' ?>
                        ">
                            <?= esc($league['status']) ?>
                        </span>
                    </td>
                    <td style="padding:0.75rem;">
                        <a href="/admin/leagues/edit/<?= $league['id'] ?>" style="color:var(--primary);text-decoration:none;margin-right:1rem;">Edit</a>
                        <a href="/admin/leagues/delete/<?= $league['id'] ?>" style="color:var(--danger);text-decoration:none;" onclick="return confirm('Eliminare?')">Del</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
