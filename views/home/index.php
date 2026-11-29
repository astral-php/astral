<!-- Vue : home/index — Hub Astral Docs (lecteur Markdown) -->

<div class="hero-hub">
    <p class="eyebrow">Hub documentation · Lecteur Markdown</p>
    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="hero-copy"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>

    <div class="hero-actions">
        <a href="/docs" class="btn btn-primary">Lire la documentation →</a>
        <a href="https://github.com/astral-php/astral/tree/main/docs" class="btn btn-ghost" target="_blank" rel="noopener">Lire sur GitHub</a>
        <a href="https://astral-php.dev/docs" class="btn btn-ghost" target="_blank" rel="noopener">Doc MVP website</a>
    </div>
</div>

<div class="feature-grid">
    <a class="feature-card" href="/docs" style="text-decoration:none;color:inherit">
        <div class="feature-card__head">
            <span class="feature-card__icon" aria-hidden="true">MD</span>
            <div>
                <p class="feature-card__kicker">Lecteur</p>
                <h3>Markdown → HTML</h3>
            </div>
        </div>
        <p>Les fichiers <code>docs/*.md</code> sont rendus ici avec blocs de code colorés. Même source que GitHub.</p>
    </a>

    <a class="feature-card" href="https://github.com/astral-php/astral/tree/main/docs" style="text-decoration:none;color:inherit" target="_blank" rel="noopener">
        <div class="feature-card__head">
            <span class="feature-card__icon is-violet" aria-hidden="true">GH</span>
            <div>
                <p class="feature-card__kicker">Public</p>
                <h3>Lire sans installer</h3>
            </div>
        </div>
        <p>Pas besoin de Composer ni de compte : ouvrez le dossier <code>docs/</code> sur GitHub.</p>
    </a>

    <a class="feature-card" href="https://astral-php.dev/docs" style="text-decoration:none;color:inherit" target="_blank" rel="noopener">
        <div class="feature-card__head">
            <span class="feature-card__icon is-emerald" aria-hidden="true">WEB</span>
            <div>
                <p class="feature-card__kicker">Website</p>
                <h3>Essentiel + tutos</h3>
            </div>
        </div>
        <p>Doc MVP v1/v2 et tutoriels sur astral-php.dev, avec liens « en savoir plus » vers GitHub.</p>
    </a>

    <div class="feature-card">
        <div class="feature-card__head">
            <span class="feature-card__icon is-sky" aria-hidden="true">APP</span>
            <div>
                <p class="feature-card__kicker">Projet</p>
                <h3>Astral Starter</h3>
            </div>
        </div>
        <p>Nouveau projet applicatif → <code>astral-starter</code> (auth + premier admin). Ce hub = docs + sandbox.</p>
    </div>
</div>

<?php if ($auth->check()): ?>
<div class="status-banner">
    <div>
        <p>
            Connecté en tant que
            <strong><?= htmlspecialchars($auth->name(), ENT_QUOTES, 'UTF-8') ?></strong>
            <?php if ($auth->is(\Core\Auth\Role::Admin)): ?>
                <span class="badge-admin">Admin</span>
            <?php endif ?>
        </p>
        <p class="muted">Sandbox locale — hors parcours lecture docs.</p>
    </div>
    <?php if ($auth->is(\Core\Auth\Role::Admin)): ?>
        <a href="/admin/users" class="btn btn-primary btn-sm">Administration →</a>
    <?php endif ?>
</div>
<?php endif ?>
