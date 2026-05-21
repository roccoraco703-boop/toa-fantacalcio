<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<div style="max-width:1200px;margin:0 auto;padding:2rem;">
    <h1 style="font-size:2rem;margin-bottom:0.5rem;"><?= esc($league['name']) ?></h1>
    <p style="color:var(--text-muted);margin-bottom:2rem;">Stagione <?= esc($league['season']) ?> &middot; Stato: <?= esc($league['status']) ?></p>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem;">
        <div style="background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
            <h3 style="font-size:1.1rem;margin-bottom:1rem;">&#128200; Classifica</h3>
            <p style="color:#666;">La classifica sarà disponibile quando la lega è attiva.</p>
        </div>

        <div style="background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
            <h3 style="font-size:1.1rem;margin-bottom:1rem;">&#128170; Giocatori</h3>
            <p style="color:#666;">Elenco giocatori in aggiornamento.</p>
        </div>

        <div style="background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
            <h3 style="font-size:1.1rem;margin-bottom:1rem;">&#128197; Calendario</h3>
            <p style="color:#666;">Il calendario verrà generato all'avvio della lega.</p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
