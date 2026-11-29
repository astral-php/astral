# Installation

## Hub docs (ce dépôt)

```bash
composer create-project astral-php/astral:^2.1 mon-docs
cd mon-docs
cp .env.example .env
php bin/console migrate
php -S 127.0.0.1:8080 -t public
```

Puis ouvrir `/docs`.

> Lecture seule possible aussi sur GitHub :  
> https://github.com/astral-php/astral/tree/main/docs

## Starter (nouveau projet)

```bash
composer create-project astral-php/astral-starter:^2.2 mon-app
cd mon-app
cp .env.example .env
php bin/console migrate
php bin/console serve
```

Le **premier compte** (`/register`) devient administrateur — c’est le parcours starter, pas celui de la doc publique.

## Après install

Voir le tutoriel site : [Créer la BD + migrate](https://astral-php.dev/tutoriels/creer-bd-migrate).

```bash
php bin/console migrate
php bin/console migrate:status
php bin/console migrate:rollback
```
