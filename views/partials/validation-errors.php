<?php

declare(strict_types=1);

/**
 * Partial : liste globale des erreurs de validation.
 * Variables : $errors (array<string, list<string>>) — optionnel.
 */
$errors = $errors ?? [];
if (empty($errors)) {
    return;
}
$flat = [];
foreach ($errors as $messages) {
    foreach ((array) $messages as $msg) {
        $flat[] = $msg;
    }
}
if (empty($flat)) {
    return;
}
?>
<div class="form-errors">
    <p><strong>Veuillez corriger les erreurs suivantes :</strong></p>
    <ul>
        <?php foreach ($flat as $msg): ?>
            <li><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
</div>
