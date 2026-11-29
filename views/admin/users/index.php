<!-- Vue : admin/users/index — Gestion des rôles utilisateurs -->

<div class="page-header">
    <div>
        <div class="page-header__meta">
            <span class="badge badge-admin-role">Administration</span>
        </div>
        <h1 class="page-header__title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="page-header__subtitle">
            <?= count($users) ?> utilisateur<?= count($users) > 1 ? 's' : '' ?> —
            <?= $adminCount ?> administrateur<?= $adminCount > 1 ? 's' : '' ?>
        </p>
    </div>
    <a href="/users">← Retour à la liste</a>
</div>

<?php if ($adminCount === 1): ?>
    <div class="warn-banner">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        <span>
            Il n'y a qu'un seul administrateur. Vous ne pouvez pas le rétrograder tant qu'aucun autre administrateur n'a été désigné.
        </span>
    </div>
<?php endif ?>

<?php if (empty($users)): ?>
    <div class="empty-panel">Aucun utilisateur enregistré.</div>
<?php else: ?>
    <div class="data-panel">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>E-mail</th>
                    <th>Rôle actuel</th>
                    <th>Changer le rôle</th>
                    <th>Inscrit le</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <?php
                    $isSelf      = $user->id === $auth->id();
                    $isLastAdmin = $user->role === \Core\Auth\Role::Admin->value && $adminCount <= 1;
                    $isDisabled  = $isSelf || $isLastAdmin;
                ?>
                <tr class="<?= $isSelf ? 'is-self' : '' ?>">
                    <td>
                        <div class="user-cell">
                            <span class="user-cell__avatar">
                                <?= mb_strtoupper(mb_substr(htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8'), 0, 1)) ?>
                            </span>
                            <div>
                                <strong><?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($isSelf): ?>
                                    <span class="you-tag">(vous)</span>
                                <?php endif ?>
                                <div class="mono">#<?= $user->id ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?php
                        $badgeClass = match ($user->role) {
                            'admin' => 'badge-admin-role',
                            'user'  => 'badge-user-role',
                            default => 'badge-neutral',
                        };
                        ?>
                        <span class="badge <?= $badgeClass ?>">
                            <?= htmlspecialchars(ucfirst($user->role), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($isDisabled): ?>
                            <span class="role-form hint-disabled">
                                <?php if ($isSelf): ?>
                                    Votre propre rôle
                                <?php elseif ($isLastAdmin): ?>
                                    Dernier admin
                                <?php endif ?>
                            </span>
                        <?php else: ?>
                            <form method="POST" action="/admin/users/<?= $user->id ?>/role" class="role-form">
                                <?= $csrf->field() ?>
                                <select name="role" class="input input-sm">
                                    <?php foreach ($roles as $r): ?>
                                        <?php if ($r === \Core\Auth\Role::Guest->value) continue; ?>
                                        <option value="<?= htmlspecialchars($r, ENT_QUOTES, 'UTF-8') ?>"
                                            <?= $user->role === $r ? 'selected' : '' ?>>
                                            <?= htmlspecialchars(ucfirst($r), ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Appliquer</button>
                            </form>
                        <?php endif ?>
                    </td>
                    <td class="mono"><?= htmlspecialchars($user->created_at, ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
