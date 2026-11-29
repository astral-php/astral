# Auth & rôles

## Rôles

Enum `Core\Auth\Role` : `Admin`, `User`, `Guest`.

## Middleware

- `AuthMiddleware` — connecté requis
- `AdminMiddleware` — admin requis (sinon 403)
- `GuestMiddleware` — invités seulement (login / register)

## Service Auth

Disponible dans les contrôleurs et partagé dans les vues (`$auth`) :

```php
$auth->check();
$auth->is(Role::Admin);
$auth->id();
$auth->name();
$auth->email();
```

## Notes

- Premier compte inscrit = admin (parcours **starter** / sandbox)
- CSRF obligatoire sur les formulaires d’écriture
- La **doc publique** (website / GitHub) ne nécessite aucun compte
