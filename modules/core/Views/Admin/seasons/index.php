<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Stagioni</div>
        <a href="/admin/seasons/create"
           style="padding:0.5rem 1rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:8px;color:#fff;text-decoration:none;font-size:0.85rem;">
            + Nuova Stagione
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
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Inizio</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Fine</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Stato</th>
                <th style="width:150px;"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($seasons as $season) : ?>
                <tr style="border-bottom:1px solid var(--dark-lighter);">
                    <td style="padding:0.75rem;color:var(--text);font-size:0.9rem;"><?= esc($season['name']) ?></td>
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($season['starts_at']) ?></td>
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($season['ends_at']) ?></td>
                    <td style="padding:0.75rem;">
                        <?php if ($season['active']) : ?>
                            <span style="padding:0.25rem 0.75rem;border-radius:20px;font-size:0.75rem;text-transform:uppercase;background:rgba(34,197,94,0.2);color:var(--success);">Attiva</span>
                        <?php else : ?>
                            <span style="padding:0.25rem 0.75rem;border-radius:20px;font-size:0.75rem;text-transform:uppercase;background:rgba(148,163,184,0.2);color:var(--text-muted);">Inattiva</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:0.75rem;">
                        <?php if (!$season['active']) : ?>
                            <a href="/admin/seasons/activate/<?= $season['id'] ?>" style="color:var(--success);text-decoration:none;margin-right:0.5rem;">Attiva</a>
                        <?php endif; ?>
                        <a href="/admin/seasons/edit/<?= $season['id'] ?>" style="color:var(--primary);text-decoration:none;margin-right:0.5rem;">Edit</a>
                        <a href="/admin/seasons/delete/<?= $season['id'] ?>" style="color:var(--danger);text-decoration:none;" onclick="return confirm('Eliminare?')">Del</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
