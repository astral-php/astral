<?php

declare(strict_types=1);

/**
 * Sommaire Astral Docs — source Markdown dans /docs.
 *
 * @return list<array{label: string, items: list<array{slug: string, title: string, file: string}>}>
 */
return [
    [
        'label' => 'Démarrer',
        'items' => [
            ['slug' => 'index', 'title' => 'Introduction', 'file' => 'index.md'],
            ['slug' => 'installation', 'title' => 'Installation', 'file' => 'installation.md'],
            ['slug' => 'structure', 'title' => 'Structure', 'file' => 'structure.md'],
        ],
    ],
    [
        'label' => 'Fondations',
        'items' => [
            ['slug' => 'routing', 'title' => 'Router', 'file' => 'routing.md'],
            ['slug' => 'container', 'title' => 'Container (DI)', 'file' => 'container.md'],
            ['slug' => 'auth', 'title' => 'Auth & rôles', 'file' => 'auth.md'],
            ['slug' => 'migrations', 'title' => 'Migrations', 'file' => 'migrations.md'],
        ],
    ],
    [
        'label' => 'Écosystème',
        'items' => [
            ['slug' => 'ecosystem', 'title' => 'Apps / Core / Composants', 'file' => 'ecosystem.md'],
            ['slug' => 'forge', 'title' => 'Astral Forge', 'file' => 'forge.md'],
            ['slug' => 'role-hub', 'title' => 'Rôle hub / website', 'file' => 'ROLE-HUB-DOCS.md'],
        ],
    ],
];
