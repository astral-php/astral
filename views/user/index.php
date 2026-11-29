<!-- Vue : user/index -->
<div class="page-header">
    <div>
        <h1 class="page-header__title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
        <?php if ($total > 0): ?>
            <p class="page-header__subtitle"><?= $total ?> utilisateur<?= $total > 1 ? 's' : '' ?></p>
        <?php endif ?>
    </div>

    <?php if ($auth->is(\Core\Auth\Role::Admin)): ?>
        <a href="/users/create" class="btn btn-primary btn-sm">+ Nouvel utilisateur</a>
    <?php endif ?>
</div>

<?php if (empty($users)): ?>
    <div class="empty-panel">
        Aucun utilisateur enregistré.
        <?php if ($auth->is(\Core\Auth\Role::Admin)): ?>
            <a href="/users/create">Créer le premier</a>.
        <?php endif ?>
    </div>
<?php else: ?>
    <div class="data-panel">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>E-mail</th>
                    <th>Rôle</th>
                    <th>Créé le</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td class="mono">#<?= $user->id ?></td>
                    <td>
                        <?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?>
                        <?php if ($user->id === $auth->id()): ?>
                            <span class="you-tag">(vous)</span>
                        <?php endif ?>
                    </td>
                    <td><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <span class="badge <?= $user->role === 'admin' ? 'badge-admin-role' : 'badge-user-role' ?>">
                            <?= htmlspecialchars(ucfirst($user->role), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($user->created_at, ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="actions">
                        <a href="/users/<?= $user->id ?>">Voir →</a>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

    <?= $viewEngine->partial('partials/pagination', ['current' => $current, 'pages' => $pages, 'baseUrl' => '/users']) ?>
<?php endif ?>
