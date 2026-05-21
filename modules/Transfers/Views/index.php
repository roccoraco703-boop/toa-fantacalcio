<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Trasferimenti</div>
        <a href="/admin/transfers/create"
           style="padding:0.5rem 1rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:8px;color:#fff;text-decoration:none;font-size:0.85rem;">
            + Nuovo Trasferimento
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
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Lega</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Squadra</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Giocatore</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Tipo</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Importo</th>
                <th style="width:120px;"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transfers as $transfer) : ?>
                <tr style="border-bottom:1px solid var(--dark-lighter);">
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($transfer['league_id']) ?></td>
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($transfer['fantasy_team_id']) ?></td>
                    <td style="padding:0.75rem;color:var(--text);font-size:0.9rem;"><?= esc($transfer['player_id']) ?></td>
                    <td style="padding:0.75rem;">
                        <span style="padding:0.25rem 0.75rem;border-radius:20px;font-size:0.75rem;text-transform:uppercase;
                            <?= $transfer['type'] === 'buy' ? 'background:rgba(34,197,94,0.2);color:var(--success);' : '' ?>
                            <?= $transfer['type'] === 'sell' ? 'background:rgba(239,68,68,0.2);color:var(--danger);' : '' ?>
                            <?= $transfer['type'] === 'loan' ? 'background:rgba(245,158,11,0.2);color:var(--warning);' : '' ?>
                            <?= $transfer['type'] === 'swap' ? 'background:rgba(99,102,241,0.2);color:var(--primary);' : '' ?>
                        ">
                            <?= esc($transfer['type']) ?>
                        </span>
                    </td>
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($transfer['amount']) ?></td>
                    <td style="padding:0.75rem;">
                        <a href="/admin/transfers/edit/<?= $transfer['id'] ?>" style="color:var(--primary);text-decoration:none;margin-right:1rem;">Edit</a>
                        <a href="/admin/transfers/delete/<?= $transfer['id'] ?>" style="color:var(--danger);text-decoration:none;" onclick="return confirm('Eliminare?')">Del</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
