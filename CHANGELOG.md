# Journal des modifications

Toutes les modifications notables de **Astral MVC** sont documentées dans ce fichier.

Le format est basé sur [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/),
et ce projet respecte le [Versioning Sémantique](https://semver.org/lang/fr/).

---

## [2.1.5] — 2026-12-04

### Ajouté

- Page Markdown [`docs/ecosystem.md`](./docs/ecosystem.md) — Apps / Core / Composants (nav Écosystème)

### Modifié

- Fallbacks version hub (`APP_VERSION` / vues) alignés **2.1.5**

## [2.1.4] — 2026-12-04 (feuille 2.2 · lot 2.2b-1)

### Modifié

- README + `/docs` classic : versions écosystème alignées (starter **2.2.2**, blog **2.1.0**, forum **1.2.0**, shop **2.0.2**, forge **1.0.0**)
- `create-project` hub `astral:^2.1` · fallback `APP_VERSION` **2.1.4**
- Require `astral-nova-design:^1.2` (Nova CSS 1.5)

## [2.1.3] — 2026-11-29

### Ajouté

- Lecteur Markdown `docs/*.md` (`DocsCatalog` + highlight) · contrat [`docs/ROLE-HUB-DOCS.md`](./docs/ROLE-HUB-DOCS.md)
- Assets Nova publiés · badges README (4) · hub recentré **astral-docs**

## [2.1.2] — 2026-11-08

### Modifié

- `/docs` : rattrapage écosystème — forge, forum, shop, versions starter/blog/core ; nav Composants + backlog Évolutions

## [2.1.1] — 2026-10-31

### Modifié

- Home / nav / `/docs` : versions **2.1**, PHP **8.3+**, install `astral:^2.1`, écosystème apps à jour
- Backlog : **astral-worker** (queue) marqué implémenté — plus « Queue de tâches » à faire

## [2.1.0] — 2026-10-30

### Modifié

- `astral-php/astral-core` **^2.1** (API hub inchangée).

### Notes

- PHP `^8.3` inchangé. Guide core : [UPGRADE-2.1](https://github.com/astral-php/astral-core/blob/main/UPGRADE-2.1.md).

## [2.0.0] — 2026-10-28

### Breaking

- PHP minimum : **`^8.3`**.
- Dépendance **`astral-php/astral-core:^2.0`** (Role enum, Cache renforcé).
- Remplacement `Role::ADMIN` / `USER` / `GUEST` → `Role::Admin` / `User` / `Guest`.

### Ajouté

- [`UPGRADE-2.0.md`](./UPGRADE-2.0.md) — migration hub 1.x → 2.0.
- Alignement démo (User, UserDao, vues admin) sur l’API Role 2.0.

### Modifié

- README, `/docs`, `APP_VERSION` / config → **2.0.0**.

---

## [1.2.8] — 2026-10-28

### Ajouté / documenté

- **Astral Shop 1.5.0** — worker (mail/PDF), stock idempotent, cache catalogue, checklist prod.
- **astral-worker 0.1.0** — file d’attente sync/database/redis.
- **astral-testing 0.1.0** — HttpTestCase, factories, fakes (events / mails / logs).
- README + `/docs` : versions shop / worker / testing à jour.
- News site : hub 1.2.8 + shop 1.5 + testing.
- **Dernier tag hub sur la ligne ^1** (avant hub/core **2.0**).

### Modifié

- Badge / `APP_VERSION` / fallback config portés à **1.2.8**.

---

## [1.2.7.1] — 2026-10-24

### Ajouté / documenté

- **Astral Shop 1.1.1** — paiement **PayPal** (Orders v2 redirect, capture, webhook, refunds).
- **astral-paypal 0.1.0** — composant Packagist (`astral-php/astral-paypal`).
- README + `/docs` : PayPal + versions shop / package à jour.
- News site : `astral-shop-1-1-1-paypal-hub-1-2-7-1`.

### Modifié

- Badge / `APP_VERSION` / fallback config portés à **1.2.7.1**.

---

## [1.2.7] — 2026-10-23

### Ajouté / documenté

- **Astral Shop 1.1.0** — Colissimo / Mondial Relay (barèmes), poids produits (`weight_g`), import CSV, point relais checkout.
- **astral-shipping 0.5.3** — barèmes matures, limites transporteur, doc sandbox API (hors calcul port).
- README + `/docs` : versions shop / shipping à jour.
- **Note :** PayPal (prévu initialement dans 1.2.7) → patch hub **1.2.7.1** après shop 1.1.1.

### Modifié

- Badge / `APP_VERSION` / fallback config portés à **1.2.7**.

---

## [1.2.6] — 2026-10-16

### Ajouté / documenté

- Application **`astral-php/astral-shop` 1.0.0** — `composer create-project astral-php/astral-shop ma_boutique`.
- Boutique : Stripe + offline, port forfait (`astral-shipping`), facture PDF, remboursements, retours colis, pages légales modèles.
- Guides install dans le dépôt shop : `docs/Installation/` (pas à pas + ouvrir une boutique FR).
- README + `/docs` : shop listé parmi les apps ; roadmap → core **2.x**.

### Modifié

- Badge / `APP_VERSION` / fallback config portés à **1.2.6**.

---

## [1.2.5] — 2026-10-09

### Ajouté / documenté

- Composants Packagist validés via sandbox : **`astral-extend-orm` 0.1.1**, **`astral-payment` 0.1.2**, **`astral-debug` 0.1.0**.
- README + `/docs` : statut composants à jour (plus « en cours »), roadmap → **1.2.6** / core **2.x**.
- Sandbox locale : MailPit + Stripe test (checkout + webhook) OK.

### Correctifs composants (packages)

- `astral-extend-orm` 0.1.1 : `fill()` coerce les scalaires vers les propriétés typées PHP 8.
- `astral-payment` 0.1.1–0.1.2 : `OrderDao` LSP + `JsonResponse::make()` sur le webhook (évite HTTP 500 après succès).

### Modifié

- Badge / `APP_VERSION` / fallback config portés à **1.2.5**.
- Smokes HTTP hub (`tests/Http/`) alignés core ≥ 1.2.4.

---

## [1.2.4] — 2026-09-30

### Ajouté / documenté

- Applications **`astral-starter` 0.1.0** et **`astral-blog` 1.0.0** publiées (GitHub / Packagist) — `create-project`.
- README + `/docs` : statut apps à jour, commandes d’installation, roadmap 1.2.5 → 1.2.6 → core 2.x.

### Modifié

- Badge / `APP_VERSION` / fallback config portés à **1.2.4**.
- Mentions publiques de `astral.md` retirées (fichier de travail interne, hors dépôt publié).

---

## [1.2.3] — 2026-09-13

### Ajouté

- Package **`astral-php/astral-core` 1.2.3** (library) : moteur extrait (`Core\`, `Database\`, `Controller\`, `helpers.php`).
- Hub produit **`astral.md`** : Apps / Core / Components.
- L’app `astral` dépend de `astral-core:^1.2` ([GitHub](https://github.com/astral-php/astral-core) / Packagist).

### Modifié

- Autoload app : uniquement `App\` — le framework vient du package core.
- `ErrorHandler` : résolution des vues d’erreur uniquement via `BASE_PATH` (contrat app hôte).
- Composants form / template / vite / auth-extra / blog : `require astral-php/astral-core:^1.2`.
- Doc `/docs` + README : version courante **1.2.3**.

---

## [1.2.2] — 2026-08-30

### Ajouté

- Documentation : `astral-auth-extra` (Packagist 0.1.0) dans le README et `/docs`.
- Sommaire `/docs` sectorisé : **Démarrer** · **Fonctionnalités** · **Composants** · **Évolutions**.

### Modifié

- Menu latéral `/docs` en **accordéon** (un panneau ouvert à la fois, ouverture auto selon le hash).
- Badge / `APP_VERSION` / fallback config portés à **1.2.2**.

---

## [1.2.1] — 2026-08-30

### Ajouté

- Installation recommandée via Packagist :
  `composer create-project astral-php/astral:^1.2 mon-projet`
  (variante exacte : `astral-php/astral:1.2.1`).
- Liens **Packagist** explicites pour les packages optionnels (form, vite, utilities, template) dans le README et `/docs`.

### Modifié

- README et documentation en ligne (`/docs`) : section installation `create-project` + clone GitHub `astral-php/astral`.
- Badge / `APP_VERSION` / fallback config portés à **1.2.1**.

---

## [1.2.0] — 2026-08-30

### Ajouté

- Documentation de l’**écosystème Composer** [astral-php](https://github.com/astral-php) :
  - **[astral-form](https://packagist.org/packages/astral-php/astral-form)** — formulaires (`FormBuilder`)
  - **[astral-vite](https://packagist.org/packages/astral-php/astral-vite)** — Vite + Tailwind
  - **[astral-utilities](https://packagist.org/packages/astral-php/astral-utilities)** — helpers `Str` / `Date` / `Arr`
  - **[astral-template](https://packagist.org/packages/astral-php/astral-template)** — layouts admin / marketing + partials UI
- Tous les packages optionnels ciblent **PHP 8.1 → 8.5**, alignés sur le core.

### Modifié

- README, documentation en ligne (`/docs`) : Phase B clôturée, version **1.2.0**.

---

## [1.1.3] — 2026-08-29

### Changements incompatibles

- **PHP minimum porté de 8.0 à 8.1** (`composer.json` : `"php": "^8.1"`). Compatible **8.1 → 8.5**. Les projets encore en PHP 8.0 doivent migrer avant de mettre à jour.

### Ajouté

- **`Core\ErrorHandler`** — gestionnaire global (exceptions, erreurs PHP, fatals) avec pages 403 / 404 / 500 ; détails techniques uniquement si `APP_DEBUG=true`.
- **`Core\Dumper\Dumper`** + helpers **`dump()`** / **`dd()`** (HTML + CLI), chargés via `autoload.files`.
- Vue **500** enrichie (stack trace en debug), vues 403 / 404 compatibles debug.
- Tests unitaires `ErrorHandlerTest` et `DumperTest`.

### Modifié

- `Application` délègue le rendu HTML des erreurs à `ErrorHandler` ; les routes `/api/*` conservent les réponses JSON.
- `FrameworkServiceProvider` enregistre et active `ErrorHandler`.
- Documentation (README, `/docs`, SPEC, plan, composants) alignée sur PHP 8.1–8.5 et la v1.1.3.

---

## [1.1.2] — 2026-04-03

### Ajouté

- Documentation de l’**écosystème Composer** [astral-php](https://github.com/astral-php) : packages optionnels **[astral-form](https://github.com/astral-php/astral-form)** (formulaires, `FormBuilder`) et **[astral-vite](https://github.com/astral-php/astral-vite)** (Vite + Tailwind, intégration via `ServiceProvider` et variable `$vite`).

### Modifié

- README, documentation en ligne (`/docs`), `astral-plan.md` : section dédiée aux composants publiés et liens vers les dépôts GitHub.

---

## [1.1.1] — 2026-03-16

### Modifié

- Facteur commun de formulaires : toutes les vues de formulaires (connexion, inscription, mot de passe oublié, réinitialisation, profil, création d’utilisateur) utilisent désormais les partials `partials/validation-errors` et `partials/field-error`, assurant une UX cohérente et centralisée.
- Documentation (README et doc web) complétée pour mettre en avant l’usage des partials et les patterns de formulaires.

### Corrigé

- Alignement mineur de la documentation avec le comportement réel des vues (affichage des erreurs et pagination avancée).

---

## [1.1.0] — 2026-03-15

### Ajouté

#### Vues et partials
- **Partials réutilisables** — `View::renderPartial()` et alias `View::partial()` pour inclure des sous-vues sans layout. Variable partagée `$viewEngine` dans toutes les vues et le layout pour éviter tout conflit avec une donnée `view`.
- **Partials fournis** (Tailwind CSS) dans `views/partials/` : `flash` (messages success/error), `validation-errors` (liste globale), `field-error` (message sous un champ), `pagination` (liens Précédent / numéros / Suivant).
- **Pagination : 3 modes d'affichage** — `simple` (Précédent / Suivant), `numbers` (toutes les pages), `elastic` (fenêtre glissante avec ellipses pour gros volumes). Variable optionnelle `$mode` dans le partial `partials/pagination`.
- Layout principal et vues (login, user/index) utilisent ces partials ; documentation README et doc web (section Partials).

#### Tests
- **AbstractDaoRelationsTest** — tests d’intégration pour l’ORM léger (`hasMany`, `belongsTo`, `findWithArticles`, `findWithCategory`) avec SQLite en mémoire.

### Modifié
- Affichage de la version sur la page d’accueil : issue de la config `APP_VERSION` (fallback 1.1.0) au lieu de `PHP_VERSION`.

### Corrigé
- Conflit de variable `$view` en vue : si des données passaient une clé `view`, elle écrasait l’instance du moteur de vues. Remplacement par la variable dédiée `$viewEngine` partagée globalement.

---

## [1.0.0] — 2026-03-11

Première publication publique d'Astral MVC — micro-framework PHP 8.x minimaliste.

### Ajouté

#### Cœur du framework (`src/`)
- **Conteneur DI** — auto-wiring via Reflection, support singleton, liaison de services
- **Pattern Service Provider** — `ServiceProviderInterface` pour l'enregistrement modulaire
- **Router** — routage par regex, routes nommées, groupes de middleware, paramètres de route
- **Request** — objet inspiré PSR encapsulant les superglobales, parsing du corps JSON
- **Objets Response** — `Response`, `JsonResponse`, `RedirectResponse`, tous testables
- **Session** — wrapper typé avec messages flash
- **CSRF Guard** — génération de token, validation, protection par formulaire ou globale
- **Validator** — validation par règles (`required`, `email`, `min`, `max`, `unique`…)
- **Logger** — logger fichier inspiré PSR-3 avec support du contexte
- **Cache** — cache fichier avec TTL
- **Mailer** — wrapper PHPMailer avec configuration SMTP
- **View** — moteur de templates PHP natif avec layouts et helper CSRF

#### Authentification (`src/Core/Auth/`)
- Inscription, connexion, déconnexion
- Garde d'authentification basée sur la session
- Système de rôles (`Role::ADMIN`, `Role::USER`)
- `AdminMiddleware` pour la protection des routes
- Panneau admin pour la gestion des rôles utilisateurs avec garde anti-blocage

#### Base de données (`src/Database/`)
- `Connection` — singleton PDO (MySQL et SQLite compatibles)
- `AbstractDao` — CRUD générique (`find`, `findAll`, `insert`, `update`, `delete`, `paginate`)
- `hasMany()` / `belongsTo()` — helpers de relations explicites 1-N et N-1 (ORM léger)
- **Système de migrations** — migrations horodatées, classe `Migrator`, cycle `up()`/`down()`
- Commandes CLI : `migrate`, `migrate:rollback`, `migrate:status`, `make:migration`

#### Événements et écouteurs (`src/Core/Events/`)
- `EventInterface`, `ListenerInterface`, `SubscriberInterface`
- `EventDispatcher` synchrone avec écouteurs résolus par le conteneur
- Événements applicatifs : `UserRegistered`, `UserLoggedIn`, `RoleChanged`

#### Console CLI (`bin/console`, `src/Core/Console/`)
- Dispatcher `Console` + `CommandInterface`
- Commandes de scaffolding : `make:model`, `make:dao`, `make:controller`, `make:module`
- Mode interactif avec helpers `ask()`, `confirm()`, `choice()`

#### API REST (`src/Core/Http/`, `src/Controller/`, `src/Core/Middleware/`)
- `ApiResponse` — réponses JSON structurées (`success`, `error`, `pagination`, `validationError`)
- `AbstractApiController` — classe de base avec méthodes helper typées
- `CorsMiddleware` — en-têtes CORS + prévol OPTIONS (HTTP 204)
- `BearerTokenMiddleware` — authentification par clé API (HTTP 401 en cas d'échec)
- Réponses d'erreur JSON pour toutes les routes `/api/*` (exceptions framework incluses)

#### Application (`app/`)
- Module d'authentification complet (inscription, connexion, profil, déconnexion)
- Module exemple : Catégories + Articles avec relations `hasMany`/`belongsTo` (`@example`)
- Contrôleurs API exemple pour Articles (CRUD complet) et Catégories (`@example`)
- `AppServiceProvider` avec câblage complet des dépendances

#### Tests (`tests/`)
- Suites de tests PHPUnit 9.6 : `Core`, `Database`, `Events`
- Tests pour `Validator`, `Container`, `Request`, `Session`, `Cache`, `Response`, `Migrator`, `EventDispatcher`

#### Documentation
- `README.md` — guide complet d'installation, utilisation, API, migrations, scaffolding
- `views/docs/index.php` — documentation web complète (servie sur `/docs`)


## Versioning

Ce projet utilise le [Versioning Sémantique](https://semver.org/lang/fr/) :
- **MAJOR** — changements incompatibles de l'API publique ou de l'architecture
- **MINOR** — nouvelles fonctionnalités, rétrocompatibles
- **PATCH** — corrections de bugs, rétrocompatibles
