<?php

declare(strict_types=1);

namespace App\Docs;

/**
 * Catalogue des pages Markdown sous /docs (source unique GitHub + hub).
 *
 * @phpstan-type NavItem array{slug: string, title: string, file: string}
 * @phpstan-type NavGroup array{label: string, items: list<NavItem>}
 */
final class DocsCatalog
{
    private string $root;

    public function __construct(?string $root = null)
    {
        $this->root = $root ?? dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'docs';
    }

    public function root(): string
    {
        return $this->root;
    }

    /** @return list<NavGroup> */
    public function navigation(): array
    {
        /** @var list<NavGroup> $nav */
        $nav = require $this->root . DIRECTORY_SEPARATOR . 'navigation.php';

        return $nav;
    }

    public function defaultSlug(): string
    {
        foreach ($this->navigation() as $group) {
            foreach ($group['items'] as $item) {
                return $item['slug'];
            }
        }

        return 'index';
    }

    /** @return NavItem|null */
    public function find(string $slug): ?array
    {
        foreach ($this->navigation() as $group) {
            foreach ($group['items'] as $item) {
                if ($item['slug'] === $slug) {
                    return $item;
                }
            }
        }

        return null;
    }

    public function resolvePath(string $file): ?string
    {
        $file = str_replace(['\\', "\0"], ['/', ''], $file);
        if ($file === '' || str_contains($file, '..')) {
            return null;
        }

        $path = $this->root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $file);
        $realRoot = realpath($this->root);
        $realFile = realpath($path);

        if ($realRoot === false || $realFile === false || !str_starts_with($realFile, $realRoot)) {
            return null;
        }

        if (!is_file($realFile) || !str_ends_with(strtolower($realFile), '.md')) {
            return null;
        }

        return $realFile;
    }

    public function read(string $file): ?string
    {
        $path = $this->resolvePath($file);

        return $path === null ? null : (string) file_get_contents($path);
    }

    public function githubUrl(string $file): string
    {
        $file = ltrim(str_replace('\\', '/', $file), '/');

        return 'https://github.com/astral-php/astral/blob/main/docs/' . $file;
    }
}
