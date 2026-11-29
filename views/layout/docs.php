<!DOCTYPE html>
<html lang="fr" data-nova-univers="premium" data-nova-theme="indigo" data-nova-mode="light" data-nova-canvas="pale">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#4f46e5">
    <title><?= htmlspecialchars($title ?? 'Astral Docs', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,600;0,9..40,700;1,9..40,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/nova/nova.css?v=1.5.0-premium">
    <link rel="stylesheet" href="/assets/nova/nova-icons.css?v=1.1.0">
    <link rel="stylesheet" href="/assets/css/hub.css?v=docs-md-reader">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/highlight.js@11.11.1/styles/github-dark.min.css">
</head>
<body class="docs-reader-body">
    <div class="wrap wrap--docs">
        <?php
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $navActive = $navActive ?? (str_starts_with($path, '/docs') ? 'docs' : '');
        ?>
        <header class="site-header site-header--docs" data-nova-header>
            <a class="brand" href="/">
                <span class="brand-mark" aria-hidden="true">✦</span>
                <span class="brand-text">
                    <span class="brand-name">Astral Docs</span>
                    <span class="brand-version">lecteur Markdown</span>
                </span>
            </a>
            <button
                class="nav-toggle"
                type="button"
                data-nova-header-toggle
                aria-controls="hub-nav-panel"
                aria-expanded="false"
                aria-label="Ouvrir le menu"
            >☰</button>
            <div class="site-header-panel" id="hub-nav-panel">
                <nav class="main-nav" aria-label="Navigation principale">
                    <a href="/" class="<?= $navActive === 'home' ? 'is-active' : '' ?>">Accueil</a>
                    <a href="/docs" class="<?= $navActive === 'docs' ? 'is-active' : '' ?>">Documentation</a>
                    <a href="https://github.com/astral-php/astral/tree/main/docs" target="_blank" rel="noopener">GitHub docs</a>
                    <a href="https://astral-php.dev/" target="_blank" rel="noopener">Site public</a>
                </nav>
                <div class="site-header-actions">
                    <?php if ($auth->check()): ?>
                        <a href="/profile" class="nav-profile">
                            <span class="nav-avatar"><?= mb_strtoupper(mb_substr($auth->name(), 0, 1)) ?></span>
                            <span class="nav-user"><?= htmlspecialchars($auth->name(), ENT_QUOTES, 'UTF-8') ?></span>
                        </a>
                        <form method="POST" action="/logout" class="nav-logout">
                            <?= $csrf->field() ?>
                            <button type="submit" class="btn btn-ghost">Déconnexion</button>
                        </form>
                    <?php else: ?>
                        <a href="/login" class="btn btn-ghost">Sandbox</a>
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
            — Markdown source · hub local ou
            <a href="https://github.com/astral-php/astral/tree/main/docs" target="_blank" rel="noopener">GitHub</a>
            —
            <a href="https://astral-php.dev/docs" target="_blank" rel="noopener">MVP website</a>
        </footer>
    </div>
    <script type="module" src="/assets/nova/nova.js?v=1.5.0-premium"></script>
    <script src="https://cdn.jsdelivr.net/npm/highlight.js@11.11.1/highlight.min.js"></script>
    <script>
      document.querySelectorAll('.markdown-body pre code').forEach(function (block) {
        hljs.highlightElement(block);
      });
    </script>
</body>
</html>
