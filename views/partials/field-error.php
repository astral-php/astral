<?php

declare(strict_types=1);

/**
 * Partial : message d'erreur sous un champ de formulaire.
 * Variables : $field (string), $errors (array<string, list<string>>).
 */
$field   = $field ?? '';
$errors  = $errors ?? [];
$message = $errors[$field][0] ?? null;
if ($message === null || $message === '') {
    return;
}
?>
<p class="field-error"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
