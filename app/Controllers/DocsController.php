<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Docs\DocsCatalog;
use App\Markdown\Markdown;
use Controller\AbstractController;
use Core\Exception\NotFoundException;
use Core\Http\Response;
use Core\View;

/**
 * Lecteur Markdown Astral Docs — source = /docs/*.md (aussi sur GitHub).
 */
final class DocsController extends AbstractController
{
    public function __construct(
        View $view,
        private DocsCatalog $catalog,
        private Markdown $markdown,
    ) {
        parent::__construct($view);
    }

    public function index(): Response
    {
        return $this->show($this->catalog->defaultSlug());
    }

    public function show(string $slug): Response
    {
        $item = $this->catalog->find($slug);
        if ($item === null) {
            throw new NotFoundException('Page de documentation introuvable.');
        }

        $raw = $this->catalog->read($item['file']);
        if ($raw === null) {
            throw new NotFoundException('Fichier Markdown introuvable.');
        }

        $html = $this->rewriteDocLinks(
            $this->stripLeadingHeading($this->markdown->toHtml($raw)),
        );

        $this->view->setLayout('docs');

        return $this->render('docs/show', [
            'title'        => $item['title'] . ' — Astral Docs',
            'pageTitle'    => $item['title'],
            'slug'         => $slug,
            'html'         => $html,
            'navigation'   => $this->catalog->navigation(),
            'githubUrl'    => $this->catalog->githubUrl($item['file']),
            'websiteDocs'  => 'https://astral-php.dev/docs',
            'navActive'    => 'docs',
        ]);
    }

    /** Ancienne doc monolithique PHP (archive). */
    public function classic(): Response
    {
        $this->view->setLayout('main');

        return $this->render('docs/classic', [
            'title'     => 'Documentation classique — Astral Docs',
            'navActive' => 'docs',
        ]);
    }

    /**
     * Évite le double H1 (titre toolbar + premier titre Markdown).
     */
    private function stripLeadingHeading(string $html): string
    {
        return (string) preg_replace('/^\s*<h1\b[^>]*>.*?<\/h1>\s*/is', '', $html, 1);
    }

    /**
     * Transforme les liens relatifs .md en routes hub /docs/{slug}.
     */
    private function rewriteDocLinks(string $html): string
    {
        $map = [];
        foreach ($this->catalog->navigation() as $group) {
            foreach ($group['items'] as $item) {
                $map[basename($item['file'])] = $item['slug'];
                $map[$item['file']] = $item['slug'];
            }
        }

        return (string) preg_replace_callback(
            '/href="([^"]+\.md)(#[^"]*)?"/i',
            static function (array $m) use ($map): string {
                $target = ltrim($m[1], './');
                $hash = $m[2] ?? '';
                $slug = $map[$target] ?? $map[basename($target)] ?? null;
                if ($slug === null) {
                    return $m[0];
                }

                return 'href="/docs/' . rawurlencode($slug) . $hash . '"';
            },
            $html,
        );
    }
}
