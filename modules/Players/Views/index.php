<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Giocatori</div>
        <a href="/admin/players/create"
           style="padding:0.5rem 1rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:8px;color:#fff;text-decoration:none;font-size:0.85rem;">
            + Nuovo Giocatore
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
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Squadra</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Ruolo</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Prezzo</th>
                <th style="text-align:left;padding:0.75rem;border-bottom:1px solid var(--dark-lighter);color:var(--text-muted);font-size:0.8rem;">Infortunato</th>
                <th style="width:120px;"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($players as $player) : ?>
                <tr style="border-bottom:1px solid var(--dark-lighter);">
                    <td style="padding:0.75rem;color:var(--text);font-size:0.9rem;"><?= esc($player['name']) ?></td>
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($player['team']) ?></td>
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($player['role']) ?></td>
                    <td style="padding:0.75rem;color:var(--text-muted);font-size:0.9rem;"><?= esc($player['price']) ?></td>
                    <td style="padding:0.75rem;">
                        <?php if ($player['injured']) : ?>
                            <span style="color:var(--danger);">&#128308;</span>
                        <?php else : ?>
                            <span style="color:var(--success);">&#128994;</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:0.75rem;">
                        <a href="/admin/players/edit/<?= $player['id'] ?>" style="color:var(--primary);text-decoration:none;margin-right:1rem;">Edit</a>
                        <a href="/admin/players/delete/<?= $player['id'] ?>" style="color:var(--danger);text-decoration:none;" onclick="return confirm('Eliminare?')">Del</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
