# Container (DI)

Injection de dépendances par constructeur. Pas de facades.

```php
$container->singleton(ArticleDao::class, fn (Container $c) => new ArticleDao(
    $c->make(PDO::class),
));

$container->bind(ArticleController::class, fn (Container $c) => new ArticleController(
    view: $c->make(View::class),
    articleDao: $c->make(ArticleDao::class),
));
```

## Providers

`config/dependencies.php` liste les providers (ordre = exécution) :

1. `FrameworkServiceProvider`
2. `DatabaseServiceProvider`
3. `AppServiceProvider`
4. puis les vôtres / packages

Un provider implémente `ServiceProviderInterface::register(...)`.
