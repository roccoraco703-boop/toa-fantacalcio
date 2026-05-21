<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Impostazioni Sito</div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div style="background:rgba(34,197,94,0.15);color:var(--success);padding:0.75rem 1rem;border-radius:10px;margin-bottom:1rem;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form action="/admin/settings/save" method="post">
        <?= csrf_field() ?>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1rem;">
            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Nome Sito</label>
                <input type="text" name="site_name" value="<?= esc($settings['site_name'] ?? '') ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Tema Attivo</label>
                <select name="active_theme"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
                    <option value="frontend" <?= ($settings['active_theme'] ?? '') === 'frontend' ? 'selected' : '' ?>>Frontend</option>
                    <option value="dark" <?= ($settings['active_theme'] ?? '') === 'dark' ? 'selected' : '' ?>>Dark</option>
                </select>
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Timezone</label>
                <input type="text" name="timezone" value="<?= esc($settings['timezone'] ?? 'Europe/Rome') ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Logo URL</label>
                <input type="text" name="site_logo" value="<?= esc($settings['site_logo'] ?? '') ?>"
                    style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Colore Primario</label>
                <input type="color" name="primary_color" value="<?= esc($settings['primary_color'] ?? '#C0392B') ?>"
                    style="width:100%;height:42px;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Colore Secondario</label>
                <input type="color" name="secondary_color" value="<?= esc($settings['secondary_color'] ?? '#333333') ?>"
                    style="width:100%;height:42px;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:10px;">
            </div>
        </div>

        <div style="margin-top:1.5rem;">
            <button type="submit"
                style="padding:0.75rem 1.5rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border:none;border-radius:10px;color:#fff;font-weight:600;cursor:pointer;">
                Salva Impostazioni
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
