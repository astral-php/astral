<!-- Vue : errors/404 -->
<div class="error-page">
    <p class="code">404</p>
    <h1>Page introuvable</h1>
    <p><?= htmlspecialchars($message ?? 'La ressource demandée n\'existe pas.', ENT_QUOTES, 'UTF-8') ?></p>
    <?php if (!empty($debug) && isset($exception) && $exception instanceof \Throwable): ?>
        <p class="debug"><?= htmlspecialchars(get_class($exception), ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif ?>
    <a href="/" class="btn btn-primary">← Retour à l'accueil</a>
</div>
