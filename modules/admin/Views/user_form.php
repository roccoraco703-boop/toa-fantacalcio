<?= $this->extend('themes/admin/layout') ?>
<?= $this->section('content') ?>
<div class="card" style="max-width:600px;">
    <div class="card-header"><div class="card-title"><?= esc($title) ?></div></div>
    <form method="post" action="<?= isset($user) ? '/admin/users/update/' . ($user->id ?? $user['id']) : '/admin/users/store' ?>">
        <?= csrf_field() ?>
        <div style="margin-bottom:1rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.25rem;">Username</label>
            <input type="text" name="username" value="<?= esc($user->username ?? $user['username'] ?? '') ?>" required style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid var(--dark-lighter); background:var(--dark); color:var(--text);">
        </div>
        <div style="margin-bottom:1rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.25rem;">Email</label>
            <input type="email" name="email" value="<?= esc($user->email ?? $user['email'] ?? '') ?>" required style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid var(--dark-lighter); background:var(--dark); color:var(--text);">
        </div>
        <div style="margin-bottom:1rem;">
            <label style="display:block; font-size:0.85rem; color:var(--text-muted); margin-bottom:0.25rem;">Password <?= isset($user) ? '(lasciare vuoto per non cambiare)' : '' ?></label>
            <input type="password" name="password" <?= isset($user) ? '' : 'required' ?> style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid var(--dark-lighter); background:var(--dark); color:var(--text);">
        </div>
        <div style="display:flex; gap:0.5rem;">
            <button type="submit" style="background:var(--primary); color:white; border:none; padding:0.75rem 1.5rem; border-radius:8px; cursor:pointer; font-weight:500;">Salva</button>
            <a href="/admin/users" style="background:var(--dark-lighter); color:var(--text); text-decoration:none; padding:0.75rem 1.5rem; border-radius:8px;">Annulla</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
