<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <div class="card-title"><?= esc($title) ?></div>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:var(--dark-lighter);">
                <th style="padding:0.75rem;text-align:left;color:var(--text-muted);font-size:0.8rem;font-weight:600;">Lega</th>
                <th style="padding:0.75rem;text-align:center;color:var(--text-muted);font-size:0.8rem;font-weight:600;">Goal</th>
                <th style="padding:0.75rem;text-align:center;color:var(--text-muted);font-size:0.8rem;font-weight:600;">Assist</th>
                <th style="padding:0.75rem;text-align:center;color:var(--text-muted);font-size:0.8rem;font-weight:600;">Giallo</th>
                <th style="padding:0.75rem;text-align:center;color:var(--text-muted);font-size:0.8rem;font-weight:600;">Rosso</th>
                <th style="padding:0.75rem;text-align:right;color:var(--text-muted);font-size:0.8rem;font-weight:600;">Azioni</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($leagues as $league) : ?>
                <tr style="border-bottom:1px solid var(--dark-lighter);">
                    <td style="padding:0.75rem;font-weight:600;"><?= esc($league['name']) ?></td>
                    <td style="padding:0.75rem;text-align:center;color:var(--text-muted);"><?= esc($league['rules']['goal_bonus'] ?? '-') ?></td>
                    <td style="padding:0.75rem;text-align:center;color:var(--text-muted);"><?= esc($league['rules']['assist_bonus'] ?? '-') ?></td>
                    <td style="padding:0.75rem;text-align:center;color:var(--text-muted);"><?= esc($league['rules']['yellow_card_malus'] ?? '-') ?></td>
                    <td style="padding:0.75rem;text-align:center;color:var(--text-muted);"><?= esc($league['rules']['red_card_malus'] ?? '-') ?></td>
                    <td style="padding:0.75rem;text-align:right;">
                        <a href="/admin/fantasy-rules/edit/<?= $league['id'] ?>" style="color:var(--primary);text-decoration:none;">Modifica</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
