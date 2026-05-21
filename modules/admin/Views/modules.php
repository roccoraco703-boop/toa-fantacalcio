<?= $this->extend('themes/admin/layout') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header"><div class="card-title">Moduli</div></div>
    <?php if (empty($modules)): ?>
        <p style="color:var(--text-muted);">Nessun modulo.</p>
    <?php else: ?>
        <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
            <thead>
                <tr style="border-bottom:1px solid var(--dark-lighter);">
                    <th style="text-align:left; padding:0.75rem;">Nome</th>
                    <th style="text-align:left; padding:0.75rem;">Slug</th>
                    <th style="text-align:left; padding:0.75rem;">Stato</th>
                    <th style="text-align:right; padding:0.75rem;">Azioni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($modules as $m): ?>
                    <tr style="border-bottom:1px solid var(--dark-lighter);">
                        <td style="padding:0.75rem;"><?= esc($m['name'] ?? $m['title'] ?? '') ?></td>
                        <td style="padding:0.75rem;"><?= esc($m['slug'] ?? '') ?></td>
                        <td style="padding:0.75rem;"><span style="color:<?= ($m['status'] ?? '') === 'active' ? 'var(--success)' : 'var(--danger)' ?>"><?= esc($m['status'] ?? 'inactive') ?></span></td>
                        <td style="padding:0.75rem; text-align:right;">
                            <a href="/admin/modules/toggle/<?= $m['id'] ?>" style="color:var(--primary); text-decoration:none;"><?= ($m['status'] ?? '') === 'active' ? 'Disattiva' : 'Attiva' ?></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
