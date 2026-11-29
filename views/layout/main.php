<!DOCTYPE html>
<html lang="fr" data-nova-univers="premium" data-nova-theme="indigo" data-nova-mode="light" data-nova-canvas="pale">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#4f46e5">
    <title><?= htmlspecialchars($title ?? 'Astral Docs', ENT_QUOTES, 'UTF-8') ?> — Astral Docs</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/nova/nova.css?v=1.5.0-premium">
    <link rel="stylesheet" href="/assets/nova/nova-icons.css?v=1.1.0">
    <link rel="stylesheet" href="/assets/css/hub.css?v=docs-hub-lot4">
</head>
<body>
    <div class="wrap">
        <?php
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $navActive = $navActive ?? (
            $path === '/' ? 'home'
            : (str_starts_with($path, '/docs') ? 'docs'
            : (str_starts_with($path, '/admin') ? 'admin'
            : (str_starts_with($path, '/users') ? 'users'
            : (str_starts_with($path, '/profile') ? 'profile' : ''))))
        );
        ?>
        <header class="site-header" data-nova-header>
            <a class="brand" href="/">
                <span class="brand-mark" aria-hidden="true">✦</span>
                <span class="brand-text">
                    <span class="brand-name">Astral Docs</span>
                    <span class="brand-version">hub v<?= htmlspecialchars($appVersion ?? '2.1.2', ENT_QUOTES, 'UTF-8') ?></span>
                </span>
            </a>
            <button
                class="nav-toggle"
                type="button"
                data-nova-header-toggle
                aria-controls="hub-nav-panel"
                aria-expanded="false"
                aria-label="Ouvrir le menu"
            >
                <span class="nav-toggle__open" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </span>
                <span class="nav-toggle__close" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </span>
            </button>
            <div class="site-header-panel" id="hub-nav-panel">
                <nav class="main-nav" aria-label="Navigation principale">
                    <a href="/" class="<?= $navActive === 'home' ? 'is-active' : '' ?>">Accueil</a>
                    <a href="/docs" class="<?= $navActive === 'docs' ? 'is-active' : '' ?>">Documentation</a>
                    <a href="https://astral-php.dev/" target="_blank" rel="noopener">Site public</a>
                    <?php if ($auth->check() && $auth->is(\Core\Auth\Role::Admin)): ?>
                        <a href="/users" class="<?= $navActive === 'users' ? 'is-active' : '' ?>">Utilisateurs</a>
                    <?php endif ?>
                </nav>
                <div class="site-header-actions">
                    <?php if ($auth->check()): ?>
                        <?php if ($auth->is(\Core\Auth\Role::Admin)): ?>
                            <a class="nav-admin-chip" href="/admin/users" title="Gestion des rôles">Admin</a>
                        <?php endif ?>
                        <a href="/profile" class="nav-profile <?= $navActive === 'profile' ? 'is-active' : '' ?>">
                            <span class="nav-avatar"><?= mb_strtoupper(mb_substr($auth->name(), 0, 1)) ?></span>
                            <span class="nav-user"><?= htmlspecialchars($auth->name(), ENT_QUOTES, 'UTF-8') ?></span>
                        </a>
                        <form method="POST" action="/logout" class="nav-logout">
                            <?= $csrf->field() ?>
                            <button type="submit" class="btn btn-ghost">Déconnexion</button>
                        </form>
                    <?php else: ?>
                        <a href="/login">Connexion</a>
                        <a class="btn btn-primary" href="/register">Inscription</a>
                    <?php endif ?>
                </div>
            </div>
        </header>

        <main>
            <?= $viewEngine->partial('partials/flash') ?>
            <?= $content ?>
        </main>

        <footer class="site-footer">
            <strong>✦ Astral Docs</strong>
            — hub technique · PHP <?= PHP_VERSION ?> · Premium indigo
            — <a href="/docs">Documentation</a>
            — <a href="https://astral-php.dev/" target="_blank" rel="noopener">astral-php.dev</a>
        </footer>
    </div>
    <script type="module" src="/assets/nova/nova.js?v=1.5.0-premium"></script>
</body>
</html>
