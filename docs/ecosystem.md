# Écosystème Astral

Trois familles Composer. Versions à jour **feuille 2.2** (hub **2.1.5**).

| Famille | Commande | Exemples |
|---------|----------|----------|
| **Application** | `composer create-project` | starter, blog, forum, shop, forge, hub docs |
| **Core** | dépendance | [`astral-php/astral-core`](https://github.com/astral-php/astral-core) **^2.2** |
| **Composant** | `composer require` | form, vite, nova-design, auth-extra, payment… |

**Nouveau projet applicatif** → starter, pas ce hub :

```bash
composer create-project astral-php/astral-starter:^2.2 mon-app
```

## Applications

| Package | Version | Rôle | Install |
|---------|---------|------|---------|
| [`astral-php/astral`](https://packagist.org/packages/astral-php/astral) | **2.1.5** | Hub docs / sandbox (lecteur Markdown) | `create-project astral-php/astral:^2.1 mon-docs` |
| [`astral-php/astral-starter`](https://packagist.org/packages/astral-php/astral-starter) | **2.2.2** | Base app Nova + CLI (auth, admin) | `create-project astral-php/astral-starter:^2.2 mon-app` |
| [`astral-php/astral-blog`](https://packagist.org/packages/astral-php/astral-blog) | **2.1.0** | Blog Nova orange | `create-project astral-php/astral-blog:^2.1 mon-blog` |
| [`astral-php/astral-forum`](https://packagist.org/packages/astral-php/astral-forum) | **1.2.0** | Forum Nova maroon · Markdown | `create-project astral-php/astral-forum:^1.2 mon-forum` |
| [`astral-php/astral-shop`](https://packagist.org/packages/astral-php/astral-shop) | **2.0.2** | Boutique (Stripe / PayPal / shipping) | `create-project astral-php/astral-shop:^2.0 ma_boutique` |
| [`astral-php/astral-forge`](https://packagist.org/packages/astral-php/astral-forge) | **1.0.0** | Générateur / atelier (nova-red) | voir [Astral Forge](forge.md) |
| [`astral-php/astral-deploy`](https://github.com/astral-php/astral-deploy) | **2.2.0** | Déploiement (Nova white) · manifest / FTP/SFTP | `create-project astral-php/astral-deploy:^2.2 astral-deploy` |

Après un `create-project` Nova :

```bash
composer nova:publish
php bin/console migrate
```

## Core & design

| Package | Contrainte hub | Rôle |
|---------|----------------|------|
| `astral-php/astral-core` | **^2.2** | HTTP, DI, router, auth, DAO, vues, CLI |
| `astral-php/astral-nova-design` | **^1.2** | Meta CSS + template + icons (Nova 1.5) |

## Composants courants

| Package | Rôle |
|---------|------|
| `astral-php/astral-form` | Formulaires (`FormBuilder`, `$form` en vue) |
| `astral-php/astral-vite` | Assets Vite + Tailwind |
| `astral-php/astral-utilities` | Helpers `Str` / `Date` / `Arr` |
| `astral-php/astral-template` | Layouts Tailwind (héritage) |
| `astral-php/astral-auth-extra` | Remember-me, throttling login |
| `astral-php/astral-extend-orm` | Modèles enrichis |
| `astral-php/astral-payment` | Stripe |
| `astral-php/astral-paypal` | PayPal Orders v2 |
| `astral-php/astral-shipping` | Frais de port |
| `astral-php/astral-worker` | Files d’attente |
| `astral-php/astral-testing` | HttpTestCase / factories (dev) |
| `astral-php/astral-debug` | Debug bar |

```bash
composer require astral-php/astral-form
# puis enregistrer le ServiceProvider dans config/dependencies.php
```

## Où lire quoi

| Canal | Contenu |
|-------|---------|
| **Ce hub** `/docs` | Référence technique (ces fichiers Markdown) |
| **GitHub** [`docs/`](https://github.com/astral-php/astral/tree/main/docs) | Même source, sans install |
| **[astral-php.dev](https://astral-php.dev)** | Vitrine, doc MVP, tutoriels, packages |
| Archive | [`/docs/classic`](/docs/classic) — ancienne doc monolithique PHP |

Voir aussi : [Rôle hub / website](ROLE-HUB-DOCS.md) · [Astral Forge](forge.md).
