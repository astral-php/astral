<!-- Vue : user/create -->
<p><a href="/users">← Retour à la liste</a></p>

<div class="auth-wrap" style="margin-top:1rem">
    <div class="auth-card">
        <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>

        <form method="POST" action="/users" class="form-stack">
            <?= $csrf->field() ?>
            <?= $viewEngine->partial('partials/validation-errors', ['errors' => $errors ?? []]) ?>

            <div class="field">
                <label for="name">Nom complet</label>
                <input type="text" id="name" name="name"
                       value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       class="input<?= !empty($errors['name']) ? ' is-invalid' : '' ?>"
                       placeholder="Jean Dupont">
                <?= $viewEngine->partial('partials/field-error', ['field' => 'name', 'errors' => $errors ?? []]) ?>
            </div>

            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       class="input<?= !empty($errors['email']) ? ' is-invalid' : '' ?>"
                       placeholder="jean@example.com">
                <?= $viewEngine->partial('partials/field-error', ['field' => 'email', 'errors' => $errors ?? []]) ?>
            </div>

            <div class="field">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" minlength="8"
                       class="input<?= !empty($errors['password']) ? ' is-invalid' : '' ?>"
                       placeholder="••••••••">
                <?= $viewEngine->partial('partials/field-error', ['field' => 'password', 'errors' => $errors ?? []]) ?>
            </div>

            <button type="submit" class="btn-block">Créer le compte</button>
        </form>
    </div>
</div>
