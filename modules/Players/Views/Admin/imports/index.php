<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Import Giocatori</div>
        <a href="/admin/players/imports/create"
           style="padding:0.5rem 1rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:8px;color:#fff;text-decoration:none;font-size:0.85rem;">
            + Nuovo Import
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
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Provider</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">File</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Record</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Stato</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Importato</th>
                <th style="width:180px;"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($imports as $import) : ?>
                <tr style="border-bottom:1px solid var(--dark-lighter);">
                    <td style="padding:0.75rem;color:var(--text);font-size:0.9rem;"><?= esc($import['provider']) ?></td>
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($import['file_path']) ?></td>
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($import['records_count']) ?></td>
                    <td style="padding:0.75rem;">
                        <span style="padding:0.25rem 0.75rem;border-radius:20px;font-size:0.75rem;text-transform:uppercase;
                            <?= $import['status'] === 'completed' ? 'background:rgba(34,197,94,0.2);color:var(--success);' : '' ?>
                            <?= $import['status'] === 'partial' ? 'background:rgba(245,158,11,0.2);color:var(--warning);' : '' ?>
                            <?= $import['status'] === 'pending' ? 'background:rgba(148,163,184,0.2);color:var(--text-muted);' : '' ?>
                        ">
                            <?= esc($import['status']) ?>
                        </span>
                    </td>
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($import['imported_at']) ?></td>
                    <td style="padding:0.75rem;">
                        <?php if ($import['status'] === 'pending' && $import['provider'] === 'csv') : ?>
                            <a href="/admin/players/imports/execute-csv/<?= $import['id'] ?>" style="color:var(--success);text-decoration:none;margin-right:0.5rem;">Esegui</a>
                        <?php endif; ?>
                        <a href="/admin/players/imports/delete/<?= $import['id'] ?>" style="color:var(--danger);text-decoration:none;" onclick="return confirm('Eliminare?')">Del</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
