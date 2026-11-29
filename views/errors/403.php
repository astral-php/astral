<!-- Vue : errors/403 -->
<div class="error-page">
    <p class="code" style="color:#fecaca">403</p>
    <h1>Accès refusé</h1>
    <p><?= htmlspecialchars($message ?? 'Vous n\'êtes pas autorisé à accéder à cette ressource.', ENT_QUOTES, 'UTF-8') ?></p>
    <?php if (!empty($debug) && isset($exception) && $exception instanceof \Throwable): ?>
        <p class="debug"><?= htmlspecialchars(get_class($exception), ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif ?>
    <a href="/" class="btn btn-primary">← Retour à l'accueil</a>
</div>
