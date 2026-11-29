# Router

```php
$router->get('/projects/:id', ProjectController::class, 'show');

$router->group('/admin', function (Router $r): void {
    $r->get('/news', AdminNewsController::class, 'index');
}, [AdminMiddleware::class]);
```

## Points clés

- Paramètres `:id`, `:slug` reçus en `string` (caster `(int)` si besoin)
- Verb spoofing HTML : `<input type="hidden" name="_method" value="DELETE">`
- Écritures web → `CsrfMiddleware`
- Contrôleurs `final`, héritent de `AbstractController`

## Exemple de contrôleur

```php
final class ProjectController extends AbstractController
{
    public function show(string $id): Response
    {
        $project = $this->projectDao->findById((int) $id);
        if ($project === null) {
            throw new NotFoundException('Projet introuvable.');
        }

        return $this->render('projects/show', [
            'project' => $project,
        ]);
    }
}
```
