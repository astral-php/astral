# Astral Docs

Hub documentation technique pour **Astral MVC** (PHP 8.3+).

Cette documentation est écrite en **Markdown** dans le dépôt. Vous pouvez :

1. **La lire ici** dans le hub (lecteur local)
2. **La lire sur GitHub** sans installer quoi que ce soit
3. Suivre l’**essentiel + tutoriels** sur [astral-php.dev](https://astral-php.dev/docs)

## Philosophie

- Architecture **explicite**, **sans magie**
- DI et routes déclarées — pas de facades
- `declare(strict_types=1);` partout
- Apps officielles = vues PHP natives

## Parcours recommandé

1. [Installation](installation.md)
2. [Structure](structure.md)
3. [Router](routing.md) · [Container](container.md) · [Migrations](migrations.md)
4. [Écosystème](ecosystem.md) — apps, core, composants
5. Sur le site : [Créer la BD + migrate](https://astral-php.dev/tutoriels/creer-bd-migrate)

## Nouveau projet applicatif

Préférez le starter, pas ce hub :

```bash
composer create-project astral-php/astral-starter:^2.2 mon-app
```

Le hub `astral-php/astral` = **documentation + sandbox**. Le starter = base de prod.
Catalogue : [Apps / Core / Composants](ecosystem.md).
