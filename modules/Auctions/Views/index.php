<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="mb-4">Gestione Aste</h1>

    <?php if (session()->has('success')): ?>
        <div class="alert alert-success"><?= session('success') ?></div>
    <?php endif; ?>
    <?php if (session()->has('error')): ?>
        <div class="alert alert-danger"><?= session('error') ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Elenco Aste</span>
            <a href="/admin/auctions/create" class="btn btn-primary btn-sm">Nuova Asta</a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Lega</th>
                        <th>Stato</th>
                        <th>Tipo</th>
                        <th class="text-end">Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($auctions as $a): ?>
                    <tr>
                        <td><?= esc($a['id']) ?></td>
                        <td><?= esc($a['name']) ?></td>
                        <td><?= esc($a['league_id']) ?></td>
                        <td>
                            <span class="badge bg-<?= $a['status'] === 'live' ? 'success' : ($a['status'] === 'paused' ? 'warning' : ($a['status'] === 'completed' ? 'secondary' : 'info')) ?>">
                                <?= esc($a['status']) ?>
                            </span>
                        </td>
                        <td><?= esc($a['type']) ?></td>
                        <td class="text-end">
                            <a href="/admin/auctions/live/<?= $a['id'] ?>" class="btn btn-sm btn-success">Live</a>
                            <?php if ($a['status'] === 'pending'): ?>
                                <form action="/admin/auctions/start/<?= $a['id'] ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-primary">Avvia</button>
                                </form>
                            <?php elseif ($a['status'] === 'live'): ?>
                                <form action="/admin/auctions/pause/<?= $a['id'] ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-warning">Pausa</button>
                                </form>
                            <?php elseif ($a['status'] === 'paused'): ?>
                                <form action="/admin/auctions/resume/<?= $a['id'] ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-primary">Riprendi</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
