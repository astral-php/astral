<?php
/** @var list<array{label: string, items: list<array{slug: string, title: string, file: string}>}> $navigation */
/** @var string $slug */
/** @var string $pageTitle */
/** @var string $html */
/** @var string $githubUrl */
/** @var string $websiteDocs */
?>
<div class="docs-reader">
    <aside class="docs-reader-sidebar" aria-label="Sommaire documentation">
        <p class="docs-reader-kicker">Astral Docs</p>
        <p class="docs-reader-note">Source Markdown · lisible aussi sur GitHub</p>
        <nav class="docs-reader-nav">
            <?php foreach ($navigation as $group): ?>
                <div class="docs-reader-group">
                    <p class="docs-reader-group-label"><?= htmlspecialchars($group['label'], ENT_QUOTES, 'UTF-8') ?></p>
                    <ul>
                        <?php foreach ($group['items'] as $item): ?>
                            <li>
                                <a
                                    href="/docs/<?= htmlspecialchars($item['slug'], ENT_QUOTES, 'UTF-8') ?>"
                                    class="<?= $item['slug'] === $slug ? 'is-active' : '' ?>"
                                ><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endforeach ?>
        </nav>
        <div class="docs-reader-aside-links">
            <a href="<?= htmlspecialchars($githubUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Voir ce fichier sur GitHub ↗</a>
            <a href="<?= htmlspecialchars($websiteDocs, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Doc MVP website ↗</a>
            <a href="/docs/classic">Archive HTML classique</a>
        </div>
    </aside>

    <article class="docs-reader-main">
        <header class="docs-reader-toolbar">
            <div>
                <p class="docs-reader-eyebrow">Documentation Markdown</p>
                <h1><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
            </div>
            <div class="docs-reader-actions">
                <a class="btn btn-ghost btn-sm" href="<?= htmlspecialchars($githubUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">GitHub</a>
                <a class="btn btn-primary btn-sm" href="<?= htmlspecialchars($websiteDocs, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Site public</a>
            </div>
        </header>

        <div class="markdown-body">
            <?= $html ?>
        </div>
    </article>
</div>
