<?php

declare(strict_types=1);

/**
 * Partial : liens de pagination.
 * Variables : $current (int), $pages (int), $baseUrl (string), $mode (string, optionnel).
 * Modes : 'simple', 'numbers', 'elastic'. Défaut : 'numbers'.
 */
$current = (int) ($current ?? 1);
$pages   = (int) ($pages ?? 1);
$baseUrl = $baseUrl ?? '?';
$mode    = $mode ?? 'numbers';
$query   = str_contains($baseUrl, '?') ? '&' : '?';

if ($pages <= 1) {
    return;
}

$url = fn(int $page) => $baseUrl . $query . 'page=' . $page;
?>
<div class="pagination" aria-label="Pagination">
    <?php if ($current > 1): ?>
        <a href="<?= htmlspecialchars($url($current - 1), ENT_QUOTES, 'UTF-8') ?>" aria-label="Page précédente">&larr;</a>
    <?php endif; ?>

    <?php if ($mode === 'numbers'): ?>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a href="<?= htmlspecialchars($url($i), ENT_QUOTES, 'UTF-8') ?>"
               class="<?= $i === $current ? 'is-active' : '' ?>"
               <?= $i === $current ? 'aria-current="page"' : '' ?>>
                <?= $i ?>
            </a>
        <?php endfor; ?>
    <?php elseif ($mode === 'elastic'): ?>
        <?php
        $items = [];
        if ($pages <= 7) {
            $items = range(1, $pages);
        } else {
            $items[] = 1;
            $windowStart = max(2, $current - 2);
            $windowEnd   = min($pages - 1, $current + 2);
            if ($windowStart > 2) {
                $items[] = '…';
            }
            for ($i = $windowStart; $i <= $windowEnd; $i++) {
                $items[] = $i;
            }
            if ($windowEnd < $pages - 1) {
                $items[] = '…';
            }
            if ($pages > 1) {
                $items[] = $pages;
            }
        }
        foreach ($items as $item):
            if ($item === '…'): ?>
                <span>…</span>
            <?php else: ?>
                <a href="<?= htmlspecialchars($url((int) $item), ENT_QUOTES, 'UTF-8') ?>"
                   class="<?= $item === $current ? 'is-active' : '' ?>"
                   <?= $item === $current ? 'aria-current="page"' : '' ?>>
                    <?= $item ?>
                </a>
            <?php endif;
        endforeach; ?>
    <?php endif; ?>

    <?php if ($current < $pages): ?>
        <a href="<?= htmlspecialchars($url($current + 1), ENT_QUOTES, 'UTF-8') ?>" aria-label="Page suivante">&rarr;</a>
    <?php endif; ?>
</div>
