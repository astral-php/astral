<!-- Vue : errors/500 -->
<div class="error-page">
    <p class="code" style="color:#fed7aa">500</p>
    <h1>Erreur serveur</h1>
    <p><?= htmlspecialchars($message ?? 'Une erreur interne est survenue. Veuillez réessayer.', ENT_QUOTES, 'UTF-8') ?></p>

    <?php if (!empty($debug) && isset($exception) && $exception instanceof \Throwable): ?>
        <div class="debug-panel">
            <p class="debug-panel__type"><?= htmlspecialchars(get_class($exception), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="debug-panel__msg"><?= htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="debug-panel__loc">
                <?= htmlspecialchars($exception->getFile(), ENT_QUOTES, 'UTF-8') ?>:<?= (int) $exception->getLine() ?>
            </p>
            <pre class="debug-panel__trace"><?= htmlspecialchars($exception->getTraceAsString(), ENT_QUOTES, 'UTF-8') ?></pre>
            <?php if ($exception->getPrevious() !== null): ?>
                <p class="debug-panel__prev">
                    Caused by <?= htmlspecialchars(get_class($exception->getPrevious()), ENT_QUOTES, 'UTF-8') ?>:
                    <?= htmlspecialchars($exception->getPrevious()->getMessage(), ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif ?>
        </div>
        <p class="debug">Visible uniquement si <code>APP_DEBUG=true</code></p>
    <?php endif ?>

    <a href="/" class="btn btn-primary">← Retour à l'accueil</a>
</div>
