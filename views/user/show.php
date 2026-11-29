<!-- Vue : user/show -->
<p><a href="/users">← Retour à la liste</a></p>

<div class="detail-card" style="margin-top:1rem">
    <div class="user-cell" style="margin-bottom:1.25rem">
        <span class="user-cell__avatar" style="width:3.25rem;height:3.25rem;font-size:1.1rem">
            <?= mb_strtoupper(mb_substr($user->name, 0, 1)) ?>
        </span>
        <div>
            <h1 style="margin:0;font-size:1.5rem;font-family:'Space Grotesk',system-ui,sans-serif">
                <?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?>
            </h1>
            <p style="margin:0.25rem 0 0;color:var(--muted);font-size:0.88rem">
                Utilisateur #<?= $user->id ?>
                <span class="badge <?= $user->role === 'admin' ? 'badge-admin-role' : 'badge-user-role' ?>">
                    <?= htmlspecialchars(ucfirst($user->role), ENT_QUOTES, 'UTF-8') ?>
                </span>
                <?php if ($user->isVerified()): ?>
                    <span class="badge" style="background:var(--success-soft);color:var(--success);border-color:#bbf7d0">Vérifié</span>
                <?php else: ?>
                    <span class="badge badge-neutral">Non vérifié</span>
                <?php endif ?>
            </p>
        </div>
    </div>

    <ul class="detail-list">
        <li>
            <span class="label">E-mail</span>
            <span class="value"><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></span>
        </li>
        <li>
            <span class="label">Rôle</span>
            <span class="value"><?= htmlspecialchars(ucfirst($user->role), ENT_QUOTES, 'UTF-8') ?></span>
        </li>
        <li>
            <span class="label">Membre depuis</span>
            <span class="value"><?= htmlspecialchars($user->created_at, ENT_QUOTES, 'UTF-8') ?></span>
        </li>
    </ul>

    <?php if ($auth->is(\Core\Auth\Role::Admin) && $user->id !== $auth->id()): ?>
        <form method="POST" action="/users/<?= $user->id ?>/delete" class="form-actions"
              onsubmit="return confirm('Supprimer définitivement cet utilisateur ?')">
            <?= $csrf->field() ?>
            <button type="submit" class="btn btn-ghost" style="color:var(--danger);border-color:#fecaca">
                Supprimer le compte
            </button>
        </form>
    <?php endif ?>
</div>
