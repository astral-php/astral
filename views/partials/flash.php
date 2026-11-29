<?php

declare(strict_types=1);

/**
 * Partial : messages flash (success, error).
 * Utilise $session (partagée globalement).
 */
if ($session->hasFlash('success')): ?>
    <div class="flash-ok" role="status">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <?= htmlspecialchars((string) $session->getFlash('success'), ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>
<?php if ($session->hasFlash('error')): ?>
    <div class="flash-err" role="alert">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        <?= htmlspecialchars((string) $session->getFlash('error'), ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif;
