<!-- Vue : profile/edit -->
<h1 class="page-header__title" style="margin-bottom:1.25rem">Mon profil</h1>

<?php $tab = ($password_tab ?? false) ? 'password' : 'profile'; ?>
<nav class="profile-tabs" aria-label="Sections du profil">
    <a href="/profile" class="<?= $tab === 'profile' ? 'is-active' : '' ?>">Informations</a>
    <a href="/profile#password" class="<?= $tab === 'password' ? 'is-active' : '' ?>">Mot de passe</a>
</nav>

<div class="detail-card" style="max-width:40rem;margin-bottom:1.25rem">
    <div class="user-cell" style="margin-bottom:1.25rem">
        <span class="user-cell__avatar" style="width:3.25rem;height:3.25rem;font-size:1.1rem">
            <?= mb_strtoupper(mb_substr($user->name ?? '', 0, 1)) ?>
        </span>
        <div>
            <strong><?= htmlspecialchars($user->name ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
            <div style="color:var(--muted);font-size:0.88rem"><?= htmlspecialchars($user->email ?? '', ENT_QUOTES, 'UTF-8') ?></div>
            <span class="badge <?= ($user->role ?? '') === 'admin' ? 'badge-admin-role' : 'badge-user-role' ?>">
                <?= htmlspecialchars(ucfirst($user->role ?? 'user'), ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>
    </div>

    <form method="POST" action="/profile" class="form-stack">
        <?= $csrf->field() ?>
        <?= $viewEngine->partial('partials/validation-errors', ['errors' => $errors ?? []]) ?>

        <div class="field">
            <label for="name">Nom complet</label>
            <input type="text" id="name" name="name"
                   value="<?= htmlspecialchars($old['name'] ?? $user->name ?? '', ENT_QUOTES, 'UTF-8') ?>"
                   class="input<?= !empty($errors['name']) ? ' is-invalid' : '' ?>">
            <?= $viewEngine->partial('partials/field-error', ['field' => 'name', 'errors' => $errors ?? []]) ?>
        </div>

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($old['email'] ?? $user->email ?? '', ENT_QUOTES, 'UTF-8') ?>"
                   class="input<?= !empty($errors['email']) ? ' is-invalid' : '' ?>">
            <?= $viewEngine->partial('partials/field-error', ['field' => 'email', 'errors' => $errors ?? []]) ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        </div>
    </form>
</div>

<div id="password-section" class="detail-card" style="max-width:40rem">
    <h2 style="margin:0 0 1.25rem;font-size:1.15rem;font-family:'Space Grotesk',system-ui,sans-serif">Changer le mot de passe</h2>

    <form method="POST" action="/profile/password" class="form-stack">
        <?= $csrf->field() ?>
        <?= $viewEngine->partial('partials/validation-errors', ['errors' => $errors ?? []]) ?>

        <div class="field">
            <label for="current_password">Mot de passe actuel</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password"
                   class="input<?= !empty($errors['current_password']) ? ' is-invalid' : '' ?>"
                   placeholder="••••••••">
            <?= $viewEngine->partial('partials/field-error', ['field' => 'current_password', 'errors' => $errors ?? []]) ?>
        </div>

        <div class="field">
            <label for="password">Nouveau mot de passe <span class="hint">(min. 8 caractères)</span></label>
            <input type="password" id="password" name="password" autocomplete="new-password" minlength="8"
                   class="input<?= !empty($errors['password']) ? ' is-invalid' : '' ?>"
                   placeholder="••••••••">
            <?= $viewEngine->partial('partials/field-error', ['field' => 'password', 'errors' => $errors ?? []]) ?>
        </div>

        <div class="field">
            <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                   class="input<?= !empty($errors['password_confirmation']) ? ' is-invalid' : '' ?>"
                   placeholder="••••••••">
            <?= $viewEngine->partial('partials/field-error', ['field' => 'password_confirmation', 'errors' => $errors ?? []]) ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-ghost">Modifier le mot de passe</button>
        </div>
    </form>
</div>
