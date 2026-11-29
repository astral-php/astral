# Astral Forge 1.0.0

Générateur / atelier Astral — **stable**.

```bash
composer create-project astral-php/astral-forge:^1.0 astral-forge
cd astral-forge
composer forge:env
composer forge:migrate
composer run serve
```

## Contenu 1.0

- Wizard `/forge/new` — recettes **blank** · **blog-lite** · **api-json**
- Atelier **Mes projets** — migrate / rollback / module / purge
- UI **nova-red** · jobs async sous Apache Windows (Laragon)

## Laragon

```env
FORGE_PHP_BIN=D:\laragon\bin\php\php-8.3.xx\php.exe
FORGE_COMPOSER_BIN=D:\laragon\bin\composer\composer.phar
```

Forge next (recettes Nova élargies) = feuille 2.2 Phase 5.
