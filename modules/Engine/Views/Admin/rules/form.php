<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <div class="card-title"><?= esc($title) ?></div>
    </div>

    <?php if (session('errors')) : ?>
        <div style="background:var(--danger);color:#fff;padding:1rem;margin:1rem;border-radius:8px;">
            <?= implode('<br>', session('errors')) ?>
        </div>
    <?php endif; ?>

    <form action="/admin/fantasy-rules/update/<?= $league['id'] ?>" method="post" style="padding:1.5rem;">
        <?= csrf_field() ?>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1.5rem;">

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Goal Bonus</label>
                <input type="number" step="0.1" name="goal_bonus" value="<?= esc($rules['goal_bonus']) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Assist Bonus</label>
                <input type="number" step="0.1" name="assist_bonus" value="<?= esc($rules['assist_bonus']) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Cartellino Giallo (malus)</label>
                <input type="number" step="0.1" name="yellow_card_malus" value="<?= esc($rules['yellow_card_malus']) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Cartellino Rosso (malus)</label>
                <input type="number" step="0.1" name="red_card_malus" value="<?= esc($rules['red_card_malus']) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Rigore Segnato (bonus)</label>
                <input type="number" step="0.1" name="penalty_scored_bonus" value="<?= esc($rules['penalty_scored_bonus']) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Rigore Sbagliato (malus)</label>
                <input type="number" step="0.1" name="penalty_missed_malus" value="<?= esc($rules['penalty_missed_malus']) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Autogol (malus)</label>
                <input type="number" step="0.1" name="own_goal_malus" value="<?= esc($rules['own_goal_malus']) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Porta Inviolata (bonus)</label>
                <input type="number" step="0.1" name="clean_sheet_bonus" value="<?= esc($rules['clean_sheet_bonus']) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Rigore Parato (bonus)</label>
                <input type="number" step="0.1" name="save_penalty_bonus" value="<?= esc($rules['save_penalty_bonus']) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Modificatore Difesa</label>
                <input type="number" step="0.01" name="defense_modifier" value="<?= esc($rules['defense_modifier']) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Punti Base Portiere</label>
                <input type="number" step="0.1" name="base_points_goal" value="<?= esc($rules['base_points_goal']) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;color:var(--text-muted);margin-bottom:0.5rem;">Bonus Capitano</label>
                <input type="number" step="0.1" name="captain_bonus" value="<?= esc($rules['captain_bonus'] ?? 0.5) ?>" style="width:100%;padding:0.75rem;background:var(--dark);border:1px solid var(--dark-lighter);border-radius:8px;color:var(--text);">
            </div>

        </div>

        <div style="margin-top:2rem;text-align:right;">
            <button type="submit" style="padding:0.75rem 1.5rem;background:linear-gradient(135deg,var(--primary),var(--secondary));border:none;border-radius:10px;color:#fff;font-weight:600;cursor:pointer;">
                Salva Regole
            </button>
            <a href="/admin/fantasy-rules" style="margin-left:1rem;color:var(--text-muted);text-decoration:none;">Annulla</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
