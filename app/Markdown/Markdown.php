<?php

declare(strict_types=1);

namespace App\Markdown;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;

/**
 * Conversion Markdown → HTML pour Astral Docs (lecteur hub).
 *
 * CommonMark + GFM : tableaux, strikethrough, autolinks, blocs de code fence.
 */
final class Markdown
{
    private MarkdownConverter $converter;

    public function __construct()
    {
        $env = new Environment([
            'html_input'         => 'strip',
            'allow_unsafe_links' => false,
        ]);
        $env->addExtension(new CommonMarkCoreExtension());
        $env->addExtension(new GithubFlavoredMarkdownExtension());
        $this->converter = new MarkdownConverter($env);
    }

    public function toHtml(string $markdown): string
    {
        if (trim($markdown) === '') {
            return '';
        }

        return $this->converter->convert($markdown)->getContent();
    }
}
