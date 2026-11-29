<!-- Vue : docs/index — Documentation Astral MVC -->

<!-- Sidebar + contenu côte à côte -->
<div class="docs-layout">

    <!-- ─── Sidebar de navigation (accordéon) ─── -->
    <aside class="docs-sidebar">
        <nav id="docs-nav" class="docs-nav">
            <p class="docs-nav-title">Sommaire</p>
            <?php
            $navGroups = [
                'Démarrer' => [
                    'intro'     => 'Introduction',
                    'structure' => 'Structure',
                ],
                'Fonctionnalités' => [
                    'router'      => 'Router',
                    'container'   => 'Container (DI)',
                    'controller'  => 'Contrôleurs',
                    'view'        => 'Vues',
                    'request'     => 'Request',
                    'response'    => 'Response',
                    'session'     => 'Session & Flash',
                    'validator'   => 'Validator',
                    'csrf'        => 'CSRF Guard',
                    'middleware'  => 'Middleware',
                    'auth'        => 'Auth & Rôles',
                    'dao'         => 'AbstractDao & DAO',
                    'migrations'  => 'Migrations DB',
                    'scaffolding' => 'Scaffolding',
                    'events'      => 'Events & Listeners',
                    'mailer'      => 'Mailer',
                    'logger'      => 'Logger',
                    'errors'      => 'Debug & erreurs',
                    'cache'       => 'Cache',
                    'console'     => 'Console CLI',
                    'providers'   => 'Service Providers',
                    'env'         => '.env & Config',
                    'admin'       => 'Admin — Rôles',
                    'relations'   => 'Relations (ORM léger)',
                    'api'         => 'API REST JSON',
                    'new-module'  => 'Créer un module',
                    'from-scratch'=> 'Projet from scratch',
                ],
                'Composants' => [
                    'ecosystem'       => 'Apps / Core / Composants',
                    'astral-starter'  => 'astral-starter 2.1',
                    'astral-blog'     => 'astral-blog 2.0',
                    'astral-forum'    => 'astral-forum 1.0',
                    'astral-shop'     => 'astral-shop 2.0',
                    'astral-forge'    => 'astral-forge 1.0',
                ],
                'Évolutions' => [
                    'evolutions' => 'Évolutions & backlog',
                ],
            ];
            $groupIndex = 0;
            foreach ($navGroups as $groupLabel => $sections):
                $openByDefault = $groupIndex === 0; // Démarrer ouvert au chargement
                $sectionIds = implode(' ', array_keys($sections));
            ?>
            <details
                class="docs-acc"
                data-sections="<?= htmlspecialchars($sectionIds) ?>"
                <?= $openByDefault ? 'open' : '' ?>
            >
                <summary class="docs-acc-summary">
                    <span class="docs-acc-label"><?= htmlspecialchars($groupLabel) ?></span>
                    <svg class="docs-acc-icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                    </svg>
                </summary>
                <ul class="docs-acc-list">
                    <?php foreach ($sections as $id => $label): ?>
                    <li>
                        <a href="#<?= $id ?>"
                           class="docs-nav-link">
                            <?= htmlspecialchars($label) ?>
                        </a>
                    </li>
                    <?php endforeach ?>
                </ul>
            </details>
            <?php
                $groupIndex++;
            endforeach;
            ?>
        </nav>
        <script>
        (function () {
            var nav = document.getElementById('docs-nav');
            if (!nav) return;
            var panels = Array.prototype.slice.call(nav.querySelectorAll('details.docs-acc'));

            function openGroupForHash(hash) {
                var id = (hash || '').replace(/^#/, '');
                if (!id) return;
                panels.forEach(function (panel) {
                    var sections = (panel.getAttribute('data-sections') || '').split(/\s+/);
                    if (sections.indexOf(id) !== -1) {
                        panel.open = true;
                    }
                });
                var link = nav.querySelector('a[href="#' + id + '"]');
                if (link) {
                    nav.querySelectorAll('.docs-nav-link').forEach(function (a) {
                        a.classList.remove('docs-nav-link-active');
                    });
                    link.classList.add('docs-nav-link-active');
                }
            }

            // Un seul panneau ouvert à la fois
            panels.forEach(function (panel) {
                panel.addEventListener('toggle', function () {
                    if (!panel.open) return;
                    panels.forEach(function (other) {
                        if (other !== panel) other.open = false;
                    });
                });
            });

            openGroupForHash(window.location.hash);
            window.addEventListener('hashchange', function () {
                openGroupForHash(window.location.hash);
            });
        })();
        </script>
    </aside>

    <!-- ─── Corps de la documentation ─── -->
    <div class="docs-main">

        <?php
        // Helper : afficher un bloc de code
        function codeBlock(string $lang, string $code): void {
            echo '<div class="docs-codeblock">';
            echo '<div class="docs-codeblock-bar">';
            echo '<span class="docs-codeblock-dot docs-codeblock-dot--red"></span>';
            echo '<span class="docs-codeblock-dot docs-codeblock-dot--yellow"></span>';
            echo '<span class="docs-codeblock-dot docs-codeblock-dot--green"></span>';
            echo '<span class="docs-codeblock-lang">' . htmlspecialchars($lang) . '</span>';
            echo '</div>';
            echo '<pre class="docs-codeblock-pre">' . htmlspecialchars(trim($code)) . '</pre>';
            echo '</div>';
        }
        ?>

        <!-- ─────────────────── INTRO ─────────────────── -->
        <section id="intro" class="docs-section">
            <div class="docs-hero">
                <div class="docs-hero-head">
                    <span class="docs-hero-mark">✦</span>
                    <div>
                        <h1 class="docs-hero-title">Astral Docs</h1>
                        <p class="docs-hero-tagline">Hub documentation technique · PHP 8.3+ · Minimaliste · Sans magie</p>
                    </div>
                </div>
                <p class="docs-hero-lead">
                    Référence développeur du micro-framework Astral MVC (PHP <strong class="docs-hero-strong">8.3 → 8.5</strong>) :
                    routeur, DI, auth, validateur, mailer, cache, CLI, error handler — architecture explicite, sans magie.
                    <strong class="docs-hero-strong">Doc MVP + tutoriels</strong> →
                    <a class="docs-link" href="https://astral-php.dev/docs" target="_blank" rel="noopener">astral-php.dev</a>.
                    Ce hub reste la <strong class="docs-hero-strong">documentation technique approfondie</strong>.
                    <span class="docs-hero-meta">
                        Hub docs <strong>v2.1.2</strong>
                        · <code class="docs-hero-code">astral-core</code> ^2.2 — PHP 8.3+ —
                        starter · blog · forum · shop · forge 1.0 · rôle interne <strong>astral-docs</strong>.
                    </span>
                </p>
            </div>

            <h2 class="docs-h2" id="intro-install">Installation rapide</h2>
            <p class="docs-p docs-p--sm">
                Hub / démo (branche <strong>2.x</strong>, actuelle <strong>2.1.2</strong>) :
            </p>
            <?php codeBlock('bash', <<<'CODE'
composer create-project astral-php/astral:^2.1 mon-projet
cd mon-projet
cp .env.example .env
# éditer .env puis :
php -S localhost:8080 -t public
CODE) ?>
            <p class="docs-muted docs-muted--xs">
                Apps officielles (feuille 2.1) :
                <code class="docs-code">astral-starter:^2.1</code>
                · <code class="docs-code">astral-blog:^2.0</code>
                · <code class="docs-code">astral-forum:^1.0</code>
                · <code class="docs-code">astral-shop:^2.0</code>
                · <code class="docs-code">astral-forge:^1.0</code> (stable)
                — détails dans <a href="#ecosystem" class="docs-link">Apps / Core / Composants</a>.
            </p>
            <p class="docs-p docs-p--sm">Depuis un clone Git :</p>
            <?php codeBlock('bash', <<<'CODE'
git clone https://github.com/astral-php/astral.git
cd astral
composer install
cp .env.example .env
php -S localhost:8080 -t public
CODE) ?>
        </section>

        <!-- ─────────────────── STRUCTURE ─────────────────── -->
        <section id="structure" class="docs-section">
            <h2 class="docs-h2">Structure du projet</h2>
            <?php codeBlock('text', <<<'CODE'
astral-mvc/
├── bin/
│   └── console                      # Entrée CLI
├── config/
│   ├── app.php                      # Config applicative (lit le .env)
│   ├── database.php                 # Config base de données
│   ├── dependencies.php             # Liste des ServiceProviders
│   └── routes.php                   # Déclaration de toutes les routes
├── database/
│   └── migrations/                  # Fichiers de migration (YYYY_MM_DD_HHMMSS_nom.php)
├── public/
│   └── index.php                    # Front controller (minimaliste)
├── src/
│   ├── Controller/
│   │   └── AbstractController.php
│   ├── Core/
│   │   ├── Application.php          # Orchestrateur principal
│   │   ├── Auth/                    # Auth, Role, Middleware (Auth/Admin/Guest)
│   │   ├── Cache.php
│   │   ├── ErrorHandler.php         # Handlers globaux + pages d'erreur
│   │   ├── Dumper/Dumper.php        # Moteur dump() / dd()
│   │   ├── Console/
│   │   │   ├── Console.php          # Dispatcher + helpers ANSI
│   │   │   ├── CommandInterface.php
│   │   │   └── Commands/
│   │   │       ├── ClearCacheCommand.php
│   │   │       ├── MigrateCommand.php           # migrate
│   │   │       ├── MigrateRollbackCommand.php   # migrate:rollback
│   │   │       ├── MigrateStatusCommand.php     # migrate:status
│   │   │       └── MakeMigrationCommand.php     # make:migration
│   │   ├── Container.php            # Conteneur DI
│   │   ├── CsrfGuard.php
│   │   ├── Exception/               # CsrfException, NotFoundException, …
│   │   ├── Http/                    # Response, JsonResponse, RedirectResponse
│   │   ├── Logger.php
│   │   ├── Mailer/Mailer.php
│   │   ├── Middleware/              # MiddlewareInterface, CsrfMiddleware
│   │   ├── Providers/               # FrameworkServiceProvider, DatabaseServiceProvider
│   │   ├── Request.php
│   │   ├── Router.php
│   │   ├── ServiceProviderInterface.php
│   │   ├── Session.php
│   │   ├── Validator.php
│   │   └── View.php
│   └── helpers.php                  # dump() / dd() (autoload Composer)
│   └── Database/
│       ├── AbstractDao.php
│       ├── Connection.php           # Singleton PDO (SQLite / MySQL)
│       ├── Exception/DatabaseException.php
│       └── Migration/
│           ├── Migration.php        # Classe abstraite (up / down)
│           └── Migrator.php         # Moteur : run, rollback, status
├── app/
│   ├── Controllers/                 # Contrôleurs applicatifs
│   ├── Dao/                         # DAOs applicatifs
│   ├── Models/                      # Modèles (User, …)
│   └── Providers/AppServiceProvider.php
├── views/
│   ├── auth/                        # login, register, verify-pending, …
│   ├── docs/                        # Documentation (cette page)
│   ├── errors/                      # 403, 404, 500
│   ├── home/
│   ├── layout/main.php              # Layout principal (Nova Design)
│   ├── profile/
│   └── user/
├── storage/
│   ├── cache/
│   └── logs/
├── .env                             # Variables d'environnement (ignoré par git)
└── .env.example                     # Modèle .env
CODE) ?>
        </section>

        <!-- ─────────────────── ROUTER ─────────────────── -->
        <section id="router" class="docs-section">
            <h2 class="docs-h2">Router</h2>
            <p class="docs-p">
                <code class="docs-code">Core\Router</code> — Routeur HTTP à expressions régulières.
                Supporte tous les verbes HTTP, les paramètres dynamiques, les middlewares par route et les groupes.
            </p>

            <h3 class="docs-h3">Enregistrer des routes</h3>
            <?php codeBlock('php', <<<'CODE'
// config/routes.php
return function (Router $router): void {

    // GET simple
    $router->get('/', HomeController::class, 'index');

    // Paramètre dynamique
    $router->get('/users/:id', UserController::class, 'show');

    // Tous les verbes HTTP
    $router->post('/users',           UserController::class, 'store');
    $router->put('/users/:id',        UserController::class, 'update');
    $router->patch('/users/:id',      UserController::class, 'partialUpdate');
    $router->delete('/users/:id',     UserController::class, 'destroy');

    // Middleware par route
    $router->get('/dashboard', DashboardController::class, 'index')
           ->middleware(AuthMiddleware::class);

    // Groupe avec préfixe et middleware partagés
    $router->group('/admin', function (Router $r): void {
        $r->get('/users', AdminController::class, 'users');
        $r->get('/stats', AdminController::class, 'stats');
    }, [AdminMiddleware::class]);
};
CODE) ?>

            <h3 class="docs-h3">Verb spoofing (formulaires HTML)</h3>
            <?php codeBlock('html', <<<'CODE'
<form method="POST" action="/users/42">
    <input type="hidden" name="_method" value="DELETE">
    <!-- … -->
</form>
CODE) ?>
        </section>

        <!-- ─────────────────── CONTAINER ─────────────────── -->
        <section id="container" class="docs-section">
            <h2 class="docs-h2">Container (Injection de dépendances)</h2>
            <p class="docs-p">
                <code class="docs-code">Core\Container</code> — Conteneur IoC léger
                avec support du autowiring, singletons et liaisons personnalisées.
            </p>
            <?php codeBlock('php', <<<'CODE'
// Singleton : une seule instance pour toute la requête
$container->singleton(Database::class, function (): Database {
    return new Database(dsn: 'sqlite:/path/app.sqlite');
});

// Bind : nouvelle instance à chaque résolution
$container->bind(MyService::class, fn(Container $c) => new MyService(
    $c->make(Database::class)
));

// Résolution automatique (autowiring)
$service = $container->make(MyService::class);

// Vérifier une liaison
if ($container->has(SomeInterface::class)) { … }
CODE) ?>
        </section>

        <!-- ─────────────────── CONTROLLER ─────────────────── -->
        <section id="controller" class="docs-section">
            <h2 class="docs-h2">Contrôleurs</h2>
            <p class="docs-p">
                Étendre <code class="docs-code">Controller\AbstractController</code>
                pour bénéficier des helpers <code>render</code>, <code>redirect</code>, <code>json</code> et <code>validate</code>.
            </p>
            <?php codeBlock('php', <<<'CODE'
namespace App\Controllers;

use Controller\AbstractController;
use Core\Http\Response;
use Core\Request;
use Core\Session;
use Core\View;

final class ArticleController extends AbstractController
{
    public function __construct(
        View            $view,
        private Request $request,
        private Session $session,
    ) {
        parent::__construct($view);
    }

    public function index(): Response
    {
        return $this->render('article/index', [
            'title'    => 'Articles',
            'articles' => [],
        ]);
    }

    public function store(): Response
    {
        $v = $this->validate($this->request->post(), [
            'title'   => 'required|min:3|max:200',
            'content' => 'required|min:10',
        ]);

        if ($v->fails()) {
            return $this->render('article/create', [
                'title'  => 'Nouvel article',
                'errors' => $v->errors(),
                'old'    => $this->request->post(),
            ]);
        }

        // … sauvegarder l'article …

        $this->session->flash('success', 'Article créé !');
        return $this->redirect('/articles');
    }

    public function show(string $id): Response
    {
        // Réponse JSON
        return $this->json(['id' => $id, 'title' => 'Mon article']);
    }
}
CODE) ?>
        </section>

        <!-- ─────────────────── VIEW ─────────────────── -->
        <section id="view" class="docs-section">
            <h2 class="docs-h2">Vues</h2>
            <p class="docs-p">
                <code class="docs-code">Core\View</code> — Moteur de templates PHP natif.
                Les vues sont chargées depuis <code>views/</code> et utilisent le layout <code>views/layout/main.php</code>.
                Les variables passées à <code>render()</code> sont disponibles directement dans le template.
            </p>
            <?php codeBlock('php', <<<'CODE'
<!-- views/article/index.php -->
<h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
<?php foreach ($articles as $article): ?>
    <p><?= htmlspecialchars($article->title, ENT_QUOTES, 'UTF-8') ?></p>
<?php endforeach ?>
CODE) ?>
            <p class="docs-muted">
                Dans le layout, les variables globales <code>$auth</code>, <code>$csrf</code>, <code>$session</code>, <code>$viewEngine</code> sont injectées automatiquement.
            </p>

            <h3 class="docs-h3">Partials (vues réutilisables)</h3>
            <p class="docs-p">
                <code>renderPartial()</code> et l’alias <code>partial()</code> permettent d’inclure une vue sans layout. La variable <code>$viewEngine</code> est disponible dans toutes les vues (nom dédié pour éviter tout conflit avec une donnée <code>view</code>) : utilisez <code>$viewEngine->partial('partials/nom', $data)</code> pour insérer un bloc réutilisable (flash, erreur de champ, pagination, etc.).
            </p>
            <p class="docs-p">Convention : <code>views/partials/</code>. Partials fournis (Nova / hub.css) :</p>
            <ul class="docs-list">
                <li><code>partials/flash</code> — messages flash success/error (utilise <code>$session</code>)</li>
                <li><code>partials/validation-errors</code> — liste globale d’erreurs (<code>$errors</code>)</li>
                <li><code>partials/field-error</code> — message sous un champ (<code>$field</code>, <code>$errors</code>)</li>
                <li><code>partials/pagination</code> — liens de pagination (<code>$current</code>, <code>$pages</code>, <code>$baseUrl</code>, <code>$mode</code> optionnel : <code>simple</code>, <code>numbers</code>, <code>elastic</code>)</li>
            </ul>
            <?php codeBlock('php', <<<'CODE'
<!-- Dans une vue ou le layout -->
<?= $viewEngine->partial('partials/flash') ?>
<?= $viewEngine->partial('partials/field-error', ['field' => 'email', 'errors' => $errors ?? []]) ?>
<?= $viewEngine->partial('partials/pagination', ['current' => $current, 'pages' => $pages, 'baseUrl' => '/users', 'mode' => 'numbers']) ?>
<!-- mode: 'simple' (Précédent/Suivant), 'numbers' (toutes les pages), 'elastic' (1 … 5 6 7 … 42) -->
CODE) ?>
        </section>

        <!-- ─────────────────── REQUEST ─────────────────── -->
        <section id="request" class="docs-section">
            <h2 class="docs-h2">Request</h2>
            <p class="docs-p">
                <code class="docs-code">Core\Request</code> — Encapsule la requête HTTP courante.
            </p>
            <?php codeBlock('php', <<<'CODE'
$request->method();          // 'GET', 'POST', 'PUT', 'DELETE', …
$request->uri();             // '/users/42'
$request->get('page', 1);   // $_GET['page'] ?? 1
$request->post('email');     // $_POST['email'] ?? null
$request->post();            // tout le tableau $_POST
$request->file('avatar');    // $_FILES['avatar']
$request->header('Accept');  // valeur d'un en-tête HTTP
$request->isJson();          // true si Content-Type: application/json
$request->isXhr();           // true si X-Requested-With: XMLHttpRequest
CODE) ?>
        </section>

        <!-- ─────────────────── RESPONSE ─────────────────── -->
        <section id="response" class="docs-section">
            <h2 class="docs-h2">Response</h2>
            <p class="docs-p">
                Trois classes dans <code class="docs-code">Core\Http\</code> :
                <code>Response</code>, <code>JsonResponse</code>, <code>RedirectResponse</code>.
                Les retourner depuis un contrôleur — le Router se charge de les envoyer.
            </p>
            <?php codeBlock('php', <<<'CODE'
// HTML (via AbstractController::render)
return $this->render('home/index', ['title' => 'Accueil']);

// JSON
return $this->json(['ok' => true, 'data' => $items], 201);

// Redirection
return $this->redirect('/dashboard');
return $this->redirect('/login', 302);

// Directement
use Core\Http\Response;
return new Response('<h1>Hello</h1>', 200, ['X-Custom' => 'value']);
CODE) ?>
        </section>

        <!-- ─────────────────── SESSION ─────────────────── -->
        <section id="session" class="docs-section">
            <h2 class="docs-h2">Session &amp; Messages flash</h2>
            <p class="docs-p">
                <code class="docs-code">Core\Session</code> — Wrapper de session avec messages flash.
            </p>
            <?php codeBlock('php', <<<'CODE'
$session->set('cart', $items);
$session->get('cart', []);
$session->has('cart');
$session->remove('cart');
$session->destroy();

// Messages flash (survivent à une seule redirection)
$session->flash('success', 'Enregistrement réussi !');
$session->flash('error',   'Une erreur est survenue.');

if ($session->hasFlash('success')) {
    echo $session->getFlash('success');  // consomme le message
}
CODE) ?>
            <p class="docs-muted">
                Les flash <code>success</code> et <code>error</code> sont affichés par le layout via le partial <code>partials/flash</code>.
            </p>
        </section>

        <!-- ─────────────────── VALIDATOR ─────────────────── -->
        <section id="validator" class="docs-section">
            <h2 class="docs-h2">Validator</h2>
            <p class="docs-p">
                <code class="docs-code">Core\Validator</code> — Validation déclarative des données entrantes.
            </p>
            <?php codeBlock('php', <<<'CODE'
$v = Validator::make($data, [
    'name'     => 'required|min:2|max:100',
    'email'    => 'required|email',
    'age'      => 'required|integer|min:18',
    'password' => 'required|min:8|confirmed',  // attend password_confirmation
    'website'  => 'url',
    'role'     => 'in:admin,user,guest',
]);

if ($v->fails()) {
    // Retourner les erreurs dans la vue
    return $this->render('form', ['errors' => $v->errors()]);
}
// Dans la vue :
// $errors['name'][0]  → premier message d'erreur pour le champ name
CODE) ?>

            <h3 class="docs-h3">Règles disponibles</h3>
            <div class="docs-table-wrap">
                <table class="docs-table">
                    <thead class="docs-thead">
                        <tr>
                            <th class="docs-th">Règle</th>
                            <th class="docs-th">Description</th>
                        </tr>
                    </thead>
                    <tbody class="docs-tbody">
                        <?php foreach ([
                            ['required',     'Champ obligatoire (non vide)'],
                            ['min:N',        'Longueur (string) ou valeur (int) ≥ N'],
                            ['max:N',        'Longueur (string) ou valeur (int) ≤ N'],
                            ['email',        'Format e-mail valide'],
                            ['url',          'URL valide (http/https)'],
                            ['integer',      'Valeur entière'],
                            ['numeric',      'Valeur numérique'],
                            ['confirmed',    'Doit correspondre au champ field_confirmation'],
                            ['in:a,b,c',     'Valeur dans la liste donnée'],
                            ['regex:/pat/',  'Correspond à l\'expression régulière'],
                        ] as [$r, $d]): ?>
                        <tr>
                            <td class="docs-td docs-td--mono docs-td--accent"><?= htmlspecialchars($r) ?></td>
                            <td class="docs-td"><?= htmlspecialchars($d) ?></td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- ─────────────────── CSRF ─────────────────── -->
        <section id="csrf" class="docs-section">
            <h2 class="docs-h2">Protection CSRF</h2>
            <p class="docs-p">
                <code class="docs-code">Core\CsrfGuard</code> — Protection automatique contre les attaques CSRF.
                Le middleware <code>CsrfMiddleware</code> vérifie chaque requête <code>POST/PUT/PATCH/DELETE</code>.
            </p>
            <?php codeBlock('html', <<<'CODE'
<!-- Dans tout formulaire POST -->
<form method="POST" action="/articles">
    <?= $csrf->field() ?>   <!-- <input type="hidden" name="_token" value="…"> -->
    …
</form>
CODE) ?>
            <?php codeBlock('php', <<<'CODE'
// Vérifier manuellement
$csrf->verifyRequest($request);   // lance CsrfException si invalide

// Obtenir uniquement le token
$token = $csrf->token();
CODE) ?>
        </section>

        <!-- ─────────────────── MIDDLEWARE ─────────────────── -->
        <section id="middleware" class="docs-section">
            <h2 class="docs-h2">Middleware</h2>
            <p class="docs-p">
                Créer une classe implémentant <code class="docs-code">Core\Middleware\MiddlewareInterface</code>.
            </p>
            <?php codeBlock('php', <<<'CODE'
namespace App\Middleware;

use Core\Http\Response;
use Core\Middleware\MiddlewareInterface;
use Core\Request;

final class ThrottleMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): mixed
    {
        // Avant le contrôleur
        if ($this->tooManyRequests($request)) {
            return new Response('Too Many Requests', 429);
        }

        $response = $next($request);   // appel du contrôleur

        // Après le contrôleur (ajouter des headers, etc.)
        return $response;
    }
}
CODE) ?>
            <?php codeBlock('php', <<<'CODE'
// Attacher à une route
$router->get('/api/data', ApiController::class, 'data')
       ->middleware(AuthMiddleware::class)
       ->middleware(ThrottleMiddleware::class);

// Ou via un groupe
$router->group('/api', function (Router $r) { … }, [
    AuthMiddleware::class,
    ThrottleMiddleware::class,
]);
CODE) ?>
        </section>

        <!-- ─────────────────── AUTH ─────────────────── -->
        <section id="auth" class="docs-section">
            <h2 class="docs-h2">Auth &amp; Rôles</h2>
            <p class="docs-p">
                <code class="docs-code">Core\Auth\Auth</code> —
                Service d'authentification par session avec gestion des rôles.
            </p>

            <?php codeBlock('php', <<<'CODE'
// Connecter / déconnecter
$auth->login($user);
$auth->logout();

// Vérifications
$auth->check();           // bool — utilisateur connecté ?
$auth->guest();           // bool — invité ?
$auth->id();              // int|null
$auth->name();            // string
$auth->email();           // string
$auth->role();            // string ('admin', 'user', …)
$auth->is(Role::Admin);   // bool
$auth->can('delete-user'); // bool (basé sur le rôle)
CODE) ?>

            <h3 class="docs-h3">Rôles disponibles</h3>
            <?php codeBlock('php', <<<'CODE'
use Core\Auth\Role;

Role::Admin  // 'admin' — tous les droits
Role::User   // 'user'  — droits standard
Role::Guest  // 'guest' — non connecté
CODE) ?>

            <h3 class="docs-h3">Middlewares d'authentification</h3>
            <div class="docs-table-wrap">
                <table class="docs-table">
                    <thead class="docs-thead">
                        <tr>
                            <th class="docs-th">Middleware</th>
                            <th class="docs-th">Effet</th>
                        </tr>
                    </thead>
                    <tbody class="docs-tbody">
                        <?php foreach ([
                            ['AuthMiddleware',  'Redirige vers /login si non connecté'],
                            ['AdminMiddleware', 'Redirige vers 403 si non admin'],
                            ['GuestMiddleware', 'Redirige vers / si déjà connecté'],
                        ] as [$m, $d]): ?>
                        <tr>
                            <td class="docs-td docs-td--mono docs-td--accent"><?= htmlspecialchars($m) ?></td>
                            <td class="docs-td"><?= htmlspecialchars($d) ?></td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>

            <h3 class="docs-h3">Flux d'inscription</h3>
            <p class="docs-p docs-p--sm">
                Après la création du <strong>premier compte</strong> (rôle <code>admin</code> automatique),
                l’administrateur paramètre le mode d’enregistrement des utilisateurs suivants
                via <code>AUTH_REGISTRATION</code> dans le <code>.env</code> :
            </p>
            <ul class="docs-list">
                <li><code class="docs-code">direct</code> — accès immédiat après inscription</li>
                <li><code class="docs-code">confirm</code> — l'utilisateur doit confirmer son e-mail (mailer requis)</li>
            </ul>
            <p class="docs-muted">
                Exemple : <code class="docs-code">AUTH_REGISTRATION=direct</code>
                (valeur par défaut). Voir aussi la section <a href="#env" class="docs-link">.env &amp; Configuration</a>.
            </p>
        </section>

        <!-- ─────────────────── DAO ─────────────────── -->
        <section id="dao" class="docs-section">
            <h2 class="docs-h2">AbstractDao &amp; DAOs</h2>
            <p class="docs-p">
                <code class="docs-code">Database\AbstractDao</code> — Base pour tous les DAOs.
                Fournit les opérations CRUD et la pagination via PDO.
            </p>
            <?php codeBlock('php', <<<'CODE'
namespace App\Dao;

use App\Models\Article;
use Database\AbstractDao;

final class ArticleDao extends AbstractDao
{
    protected function getTable(): string  { return 'articles'; }
    protected function getClass(): string  { return Article::class; }

    // Méthodes héritées disponibles :
    // findAll(): array
    // findById(int $id): ?object
    // insert(array $data): int
    // update(int $id, array $data): void
    // delete(int $id): void
    // count(): int
    // paginate(int $page, int $perPage): array  → ['data'=>[], 'total'=>int, 'pages'=>int, 'current'=>int]

    // Méthode personnalisée
    public function findPublished(): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM articles WHERE published = 1 ORDER BY created_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_CLASS, Article::class);
    }
}
CODE) ?>
            <?php codeBlock('php', <<<'CODE'
// Dans un contrôleur
$result = $this->articleDao->paginate(page: (int) $request->get('page', 1), perPage: 10);
// $result = ['data' => [...], 'total' => 42, 'pages' => 5, 'current' => 1]

return $this->render('article/index', [
    'articles' => $result['data'],
    'total'    => $result['total'],
    'pages'    => $result['pages'],
    'current'  => $result['current'],
]);
CODE) ?>
        </section>

        <!-- ─────────────────── MIGRATIONS ─────────────────── -->
        <section id="migrations" class="docs-section">
            <h2 class="docs-h2">Migrations DB</h2>
            <p class="docs-p">
                Le système de migrations versionne le schéma de base de données via des fichiers PHP
                dans <code class="docs-code">database/migrations/</code>.
                La table <code>migrations</code> est créée automatiquement et est compatible <strong>SQLite</strong> et <strong>MySQL</strong>.
            </p>

            <h3 class="docs-h3">Convention de nommage</h3>
            <p class="docs-p docs-p--sm">
                Chaque fichier suit le pattern <code class="docs-code">YYYY_MM_DD_HHMMSS_nom_en_snake_case.php</code>
                et définit une classe dont le nom est le <strong>StudlyCase du suffixe</strong>.
            </p>
            <?php codeBlock('text', <<<'CODE'
2026_03_11_100000_create_articles_table.php  →  class CreateArticlesTable
2026_03_12_083000_add_slug_to_articles_table.php  →  class AddSlugToArticlesTable
CODE) ?>

            <h3 class="docs-h3">Commandes CLI</h3>
            <?php codeBlock('bash', <<<'CODE'
# Générer un nouveau fichier de migration (stub automatique)
php bin/console make:migration create_articles_table

# Appliquer toutes les migrations en attente
php bin/console migrate

# Vérifier l'état de toutes les migrations
php bin/console migrate:status

# Annuler le dernier batch de migrations
php bin/console migrate:rollback
CODE) ?>

            <h3 class="docs-h3">Anatomie d'un fichier de migration</h3>
            <?php codeBlock('php', <<<'CODE'
<?php
declare(strict_types=1);

use Database\Migration\Migration;

class CreateArticlesTable extends Migration
{
    public function up(\PDO $pdo): void
    {
        $driver = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);

        if ($driver === 'sqlite') {
            $pdo->exec(<<<'SQL'
                CREATE TABLE IF NOT EXISTS articles (
                    id         INTEGER  PRIMARY KEY,
                    title      TEXT     NOT NULL,
                    content    TEXT     NOT NULL,
                    user_id    INTEGER  NOT NULL,
                    created_at TEXT     NOT NULL DEFAULT (datetime('now'))
                )
            SQL);
        } else {
            $pdo->exec(<<<'SQL'
                CREATE TABLE IF NOT EXISTS `articles` (
                    `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
                    `title`      VARCHAR(255)  NOT NULL,
                    `content`    TEXT          NOT NULL,
                    `user_id`    INT UNSIGNED  NOT NULL,
                    `created_at` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            SQL);
        }
    }

    public function down(\PDO $pdo): void
    {
        $pdo->exec('DROP TABLE IF EXISTS articles');
    }
}
CODE) ?>

            <h3 class="docs-h3">Résultat de <code>migrate:status</code></h3>
            <?php codeBlock('text', <<<'CODE'
+---------------------------------------------------+---------+-------+---------------------+
| Migration                                         | Statut  | Batch | Exécutée le         |
+---------------------------------------------------+---------+-------+---------------------+
| 2026_03_11_000001_create_users_table.php          | applied | 1     | 2026-03-11 10:00:00 |
| 2026_03_11_100000_create_articles_table.php       | pending | -     | -                   |
+---------------------------------------------------+---------+-------+---------------------+
CODE) ?>

            <h3 class="docs-h3">Statuts</h3>
            <div class="docs-table-wrap">
                <table class="docs-table">
                    <thead class="docs-thead">
                        <tr>
                            <th class="docs-th">Statut</th>
                            <th class="docs-th">Signification</th>
                        </tr>
                    </thead>
                    <tbody class="docs-tbody">
                        <?php foreach ([
                            ['applied', 'docs-status-applied',  'Migration exécutée et enregistrée en base'],
                            ['pending', 'docs-status-pending', 'Fichier présent, pas encore appliqué'],
                            ['orphan',  'docs-status-orphan',    'Enregistrement en base mais fichier supprimé'],
                        ] as [$s, $color, $d]): ?>
                        <tr>
                            <td class="docs-td docs-td--mono docs-td--status <?= $color ?>"><?= htmlspecialchars($s) ?></td>
                            <td class="docs-td"><?= htmlspecialchars($d) ?></td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>

            <h3 class="docs-h3">Système de batches</h3>
            <p class="docs-p docs-p--sm">
                Chaque exécution de <code>migrate</code> crée un nouveau <strong>batch</strong> numéroté.
                <code>migrate:rollback</code> annule <em>toutes</em> les migrations du dernier batch en ordre inverse,
                garantissant un retour propre même si plusieurs migrations ont été appliquées ensemble.
            </p>
        </section>

        <!-- ─────────────────── SCAFFOLDING ─────────────────── -->
        <section id="scaffolding" class="docs-section">
            <h2 class="docs-h2">Scaffolding — Générateur de code</h2>
            <p class="docs-p">
                Le générateur crée automatiquement le squelette d'un module complet
                (Modèle, DAO, Contrôleur, Migration) en une seule commande, avec un
                <strong>mode interactif guidé</strong> ou un <strong>mode direct</strong>.
            </p>

            <h3 class="docs-h3">Mode interactif <span class="docs-badge docs-badge--accent">recommandé</span></h3>
            <?php codeBlock('bash', <<<'CODE'
php bin/console make:module
CODE) ?>
            <p class="docs-p docs-p--sm">Le prompt guide étape par étape :</p>
            <?php codeBlock('text', <<<'CODE'
✦ Astral MVC — Générateur de module

? Nom de l'entité (PascalCase) [Article] : Article

? Que souhaitez-vous générer ?
  ▶ [a] Tout (Model + DAO + Controller + Migration)
    [m] Model seulement
    [d] DAO seulement
    [c] Controller seulement
    [g] Migration seulement
  Votre choix [a] :

? Type de contrôleur
  ▶ [resource] Web CRUD (HTML + vues)
    [api]      API REST (JSON)
    [empty]    Vide (à compléter)
  Votre choix [resource] :

? Confirmer la génération ? [O/n] :

  ✓ app/Models/Article.php
  ✓ app/Dao/ArticleDao.php
  ✓ app/Controllers/ArticleController.php
  ✓ database/migrations/…_create_articles_table.php
CODE) ?>

            <h3 class="docs-h3">Mode direct</h3>
            <?php codeBlock('bash', <<<'CODE'
# Module complet (web CRUD par défaut)
php bin/console make:module Article

# Contrôleur API JSON
php bin/console make:module Article --api

# Sans migration (table déjà existante)
php bin/console make:module Article --no-migrate

# Fichiers individuels
php bin/console make:model Article
php bin/console make:dao Article
php bin/console make:controller Article --resource
php bin/console make:controller Article --api
CODE) ?>

            <h3 class="docs-h3">Ce que génère chaque commande</h3>
            <div class="docs-table-wrap">
                <table class="docs-table">
                    <thead class="docs-thead">
                        <tr>
                            <th class="docs-th">Commande</th>
                            <th class="docs-th">Fichier généré</th>
                            <th class="docs-th">Description</th>
                        </tr>
                    </thead>
                    <tbody class="docs-tbody">
                        <?php foreach ([
                            ['make:model Article',                  'app/Models/Article.php',             'Modèle anémique avec propriétés typées'],
                            ['make:dao Article',                    'app/Dao/ArticleDao.php',              'DAO héritant d\'AbstractDao, table auto-déduite'],
                            ['make:controller Article --resource',  'app/Controllers/ArticleController.php','7 actions CRUD (index, show, create, store, edit, update, destroy)'],
                            ['make:controller Article --api',       'app/Controllers/ArticleController.php','5 actions JSON avec codes HTTP corrects'],
                            ['make:migration create_articles_table','database/migrations/….php',           'Migration CREATE TABLE SQLite + MySQL'],
                            ['make:module Article',                 'Les 4 fichiers ci-dessus',            'Module complet en une commande'],
                        ] as [$cmd, $file, $desc]): ?>
                        <tr>
                            <td class="docs-td docs-td--mono docs-td--accent docs-td--xs"><?= htmlspecialchars($cmd) ?></td>
                            <td class="docs-td docs-td--muted docs-td--xs"><?= htmlspecialchars($file) ?></td>
                            <td class="docs-td docs-td--xs"><?= htmlspecialchars($desc) ?></td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>

            <h3 class="docs-h3">Après la génération — étapes manuelles</h3>
            <?php codeBlock('bash', <<<'CODE'
# 1. Appliquer la migration
php bin/console migrate
CODE) ?>
            <?php codeBlock('php', <<<'CODE'
// 2. Enregistrer dans app/Providers/AppServiceProvider.php
$container->singleton(ArticleDao::class, fn($c) => new ArticleDao($c->make(PDO::class)));
$container->bind(ArticleController::class, fn($c) => new ArticleController(
    view:       $c->make(View::class),
    request:    $c->make(Request::class),
    session:    $c->make(Session::class),
    articleDao: $c->make(ArticleDao::class),
));
CODE) ?>
            <?php codeBlock('php', <<<'CODE'
// 3. Ajouter les routes dans config/routes.php
$router->group('', function (Router $r): void {
    $r->get('/articles',             ArticleController::class, 'index');
    $r->get('/articles/create',      ArticleController::class, 'create');
    $r->post('/articles',            ArticleController::class, 'store');
    $r->get('/articles/:id',         ArticleController::class, 'show');
    $r->get('/articles/:id/edit',    ArticleController::class, 'edit');
    $r->put('/articles/:id',         ArticleController::class, 'update');
    $r->post('/articles/:id/delete', ArticleController::class, 'destroy');
}, [AuthMiddleware::class, CsrfMiddleware::class]);
CODE) ?>
        </section>

        <!-- ─────────────────── EVENTS & LISTENERS ─────────────────── -->
        <section id="events" class="docs-section">
            <h2 class="docs-h2">Events &amp; Listeners</h2>
            <p class="docs-p">
                Le système d'événements découple les <strong>effets de bord</strong> (emails, logs, notifications)
                des contrôleurs. <code class="docs-code">Core\Events\EventDispatcher</code>
                est synchrone, sans dépendance externe, et s'intègre au Container DI.
            </p>

            <h3 class="docs-h3">Interfaces</h3>
            <div class="docs-table-wrap">
                <table class="docs-table">
                    <thead class="docs-thead"><tr>
                        <th class="docs-th">Interface</th>
                        <th class="docs-th">Rôle</th>
                    </tr></thead>
                    <tbody class="docs-tbody">
                        <tr><td class="docs-td"><code>EventInterface</code></td><td class="docs-td">Marqueur commun à tous les événements</td></tr>
                        <tr class="docs-tr docs-tr--alt"><td class="docs-td"><code>ListenerInterface</code></td><td class="docs-td">Contrat <code>handle(EventInterface): void</code></td></tr>
                        <tr><td class="docs-td"><code>SubscriberInterface</code></td><td class="docs-td">Regroupe plusieurs listeners dans une seule classe</td></tr>
                    </tbody>
                </table>
            </div>

            <h3 class="docs-h3">Créer un événement</h3>
            <?php codeBlock('PHP', <<<'CODE'
// app/Events/OrderPlaced.php
final class OrderPlaced implements EventInterface
{
    public function __construct(
        public Order $order,
        public User  $customer,
    ) {}
}
CODE) ?>

            <h3 class="docs-h3">Créer un listener</h3>
            <?php codeBlock('PHP', <<<'CODE'
// app/Listeners/SendOrderConfirmation.php
final class SendOrderConfirmation implements ListenerInterface
{
    public function __construct(private Mailer $mailer) {}

    public function handle(EventInterface $event): void
    {
        assert($event instanceof OrderPlaced);
        $this->mailer->send($event->customer->email, 'Commande reçue', '…');
    }
}
CODE) ?>

            <h3 class="docs-h3">Enregistrer &amp; dispatcher</h3>
            <?php codeBlock('PHP', <<<'CODE'
// Dans AppServiceProvider::register()
$dispatcher->listen(OrderPlaced::class, SendOrderConfirmation::class);

// Listener callable (ad hoc)
$dispatcher->listen(OrderPlaced::class, fn(OrderPlaced $e) => logger()->info('commande', ['id' => $e->order->id]));

// Depuis un contrôleur
$this->dispatcher->dispatch(new OrderPlaced($order, $user));
CODE) ?>

            <h3 class="docs-h3">Subscriber (regroupement)</h3>
            <?php codeBlock('PHP', <<<'CODE'
final class ShopSubscriber implements SubscriberInterface
{
    public function subscribe(EventDispatcher $dispatcher): void
    {
        $dispatcher->listen(OrderPlaced::class,  SendOrderConfirmation::class);
        $dispatcher->listen(OrderShipped::class, SendShippingNotification::class);
    }
}

// Dans AppServiceProvider :
$dispatcher->subscribe(ShopSubscriber::class);
CODE) ?>

            <h3 class="docs-h3">Événements fournis</h3>
            <div class="docs-table-wrap">
                <table class="docs-table">
                    <thead class="docs-thead"><tr>
                        <th class="docs-th">Événement</th>
                        <th class="docs-th">Déclenché par</th>
                        <th class="docs-th">Listeners actifs</th>
                    </tr></thead>
                    <tbody class="docs-tbody">
                        <tr><td class="docs-td"><code>UserRegistered</code></td><td class="docs-td"><code>AuthController::register()</code></td><td class="docs-td"><code>SendWelcomeEmail</code>, <code>LogUserActivity</code></td></tr>
                        <tr class="docs-tr docs-tr--alt"><td class="docs-td"><code>UserLoggedIn</code></td><td class="docs-td"><code>AuthController::login()</code></td><td class="docs-td"><code>LogUserActivity</code></td></tr>
                    </tbody>
                </table>
            </div>

            <div class="docs-callout docs-callout-info">
                <strong>Bonne pratique :</strong> les listeners ne doivent jamais bloquer l'utilisateur.
                Encapsulez les opérations risquées (email, I/O) dans un <code>try/catch</code> et
                loguez l'erreur plutôt que de la propager.
            </div>
        </section>

        <!-- ─────────────────── MAILER ─────────────────── -->
        <section id="mailer" class="docs-section">
            <h2 class="docs-h2">Mailer</h2>
            <p class="docs-p">
                <code class="docs-code">Core\Mailer\Mailer</code> — Envoi d'e-mails via PHPMailer (SMTP) ou <code>mail()</code> natif.
            </p>
            <?php codeBlock('php', <<<'CODE'
// Injecter Mailer via le constructeur
final class NotifController extends AbstractController
{
    public function __construct(
        View          $view,
        private Mailer $mailer,
    ) {
        parent::__construct($view);
    }

    public function notify(): Response
    {
        $this->mailer->send(
            to:      'user@example.com',
            subject: 'Bienvenue !',
            html:    '<h1>Bonjour</h1><p>Votre compte est créé.</p>',
        );

        return $this->redirect('/');
    }
}
CODE) ?>
            <h3 class="docs-h3">Configuration .env</h3>
            <?php codeBlock('env', <<<'CODE'
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=votre_user
MAIL_PASSWORD=votre_pass
MAIL_ENCRYPTION=tls
MAIL_FROM=noreply@monsite.com
MAIL_FROM_NAME="Astral MVC"
CODE) ?>
        </section>

        <!-- ─────────────────── LOGGER ─────────────────── -->
        <section id="logger" class="docs-section">
            <h2 class="docs-h2">Logger</h2>
            <p class="docs-p">
                <code class="docs-code">Core\Logger</code> — Logger fichier par jour dans <code>storage/logs/</code>.
            </p>
            <?php codeBlock('php', <<<'CODE'
$logger->debug('Détail technique', ['query' => $sql]);
$logger->info('Utilisateur connecté', ['id' => $userId]);
$logger->warning('Tentative de connexion échouée', ['email' => $email]);
$logger->error('PDOException', ['message' => $e->getMessage()]);

// Format de log : [2026-03-09 14:32:11] [ERROR] PDOException {"message":"…"}
// Fichier : storage/logs/2026-03-09.log
CODE) ?>
        </section>

        <!-- ─────────────────── DEBUG & ERREURS ─────────────────── -->
        <section id="errors" class="docs-section">
            <h2 class="docs-h2">Debug &amp; erreurs</h2>
            <p class="docs-p">
                Depuis la <strong>v1.1.3</strong>, le core inclut <code class="docs-code">Core\ErrorHandler</code>
                et les helpers <code>dump()</code> / <code>dd()</code> — zéro dépendance, activés automatiquement.
            </p>
            <h3 class="docs-h3">Inspecter une variable</h3>
            <?php codeBlock('php', <<<'CODE'
dump($user, $request->body);  // affiche et continue
dd($payload);                 // affiche et stoppe (Dump and Die)
CODE) ?>
            <h3 class="docs-h3">Comportement des erreurs</h3>
            <div class="docs-table-wrap docs-table-wrap--card">
                <table class="docs-table">
                    <thead class="docs-thead">
                        <tr>
                            <th class="docs-th">Situation</th>
                            <th class="docs-th">HTML</th>
                            <th class="docs-th">API <code>/api/*</code></th>
                        </tr>
                    </thead>
                    <tbody class="docs-tbody">
                        <tr>
                            <td class="docs-td docs-td--mono docs-td--xs">NotFoundException</td>
                            <td class="docs-td">404</td>
                            <td class="docs-td">JSON 404</td>
                        </tr>
                        <tr>
                            <td class="docs-td docs-td--mono docs-td--xs">Authorization / Csrf</td>
                            <td class="docs-td">403</td>
                            <td class="docs-td">JSON 403</td>
                        </tr>
                        <tr>
                            <td class="docs-td docs-td--mono docs-td--xs">Autre Throwable / fatal</td>
                            <td class="docs-td">500 (+ log)</td>
                            <td class="docs-td">JSON 500 (+ log)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="docs-muted">
                Avec <code class="docs-code">APP_DEBUG=true</code>, la page 500 affiche classe, message, fichier et stack trace.
                En production (<code>APP_DEBUG=false</code>), message générique uniquement.
            </p>
            <p class="docs-muted docs-muted--xs">
                Prérequis PHP : <strong>8.3 → 8.5</strong>.
            </p>
        </section>

        <!-- ─────────────────── CACHE ─────────────────── -->
        <section id="cache" class="docs-section">
            <h2 class="docs-h2">Cache fichier</h2>
            <p class="docs-p">
                <code class="docs-code">Core\Cache</code> — Cache clé/valeur en fichier avec TTL.
                Stockage dans <code>storage/cache/</code>.
            </p>
            <?php codeBlock('php', <<<'CODE'
// Lire ou calculer (pattern cache-aside)
$data = $cache->remember('homepage_stats', ttl: 300, callback: function () {
    return $this->statsDao->getAll();
});

$cache->set('key', $value, ttl: 60);  // 60 secondes
$value = $cache->get('key', 'default');
$cache->has('key');
$cache->forget('key');
$cache->flush();                       // vider tout le cache

// CLI
php bin/console cache:clear
CODE) ?>
        </section>

        <!-- ─────────────────── CONSOLE ─────────────────── -->
        <section id="console" class="docs-section">
            <h2 class="docs-h2">Console CLI</h2>
            <p class="docs-p">
                <code class="docs-code">Core\Console\Console</code> — Mini-console extensible avec helpers ANSI colorés.
            </p>

            <h3 class="docs-h3">Commandes intégrées</h3>
            <?php codeBlock('bash', <<<'CODE'
# Lister toutes les commandes
php bin/console list

# ── Scaffolding ──────────────────────────────────────────────
php bin/console make:module                     # mode interactif guidé
php bin/console make:module Article             # module complet
php bin/console make:module Article --api       # module API JSON
php bin/console make:model Article
php bin/console make:dao Article
php bin/console make:controller Article --resource
php bin/console make:controller Article --api
php bin/console make:migration create_articles_table

# ── Migrations ───────────────────────────────────────────────
php bin/console migrate
php bin/console migrate:status
php bin/console migrate:rollback

# ── Cache ─────────────────────────────────────────────────────
php bin/console cache:clear
CODE) ?>

            <h3 class="docs-h3">Créer une commande applicative</h3>
            <?php codeBlock('php', <<<'CODE'
// app/Console/Commands/SeedUsersCommand.php
namespace App\Console\Commands;

use Core\Console\CommandInterface;
use Core\Console\Console;

final class SeedUsersCommand implements CommandInterface
{
    public function getName(): string        { return 'db:seed'; }
    public function getDescription(): string { return 'Insère des données de test'; }

    public function execute(array $args, Console $console): int
    {
        $console->info('Insertion des données…');
        // … logique de seed …
        $console->success('Base de données peuplée.');
        return 0;
    }
}
CODE) ?>
            <?php codeBlock('php', <<<'CODE'
// bin/console — enregistrer la commande applicative
$console->register(new App\Console\Commands\SeedUsersCommand());
CODE) ?>
        </section>

        <!-- ─────────────────── PROVIDERS ─────────────────── -->
        <section id="providers" class="docs-section">
            <h2 class="docs-h2">Service Providers</h2>
            <p class="docs-p">
                Les bindings du conteneur sont organisés en <em>Service Providers</em>
                qui implémentent <code class="docs-code">Core\ServiceProviderInterface</code>.
            </p>
            <?php codeBlock('php', <<<'CODE'
// config/dependencies.php  — liste ordonnée des providers
return [
    FrameworkServiceProvider::class,  // Session, Logger, Cache, Request, View, CSRF, Auth
    DatabaseServiceProvider::class,   // PDO
    AppServiceProvider::class,        // DAOs + Contrôleurs applicatifs
];
CODE) ?>
            <?php codeBlock('php', <<<'CODE'
// Créer votre propre provider
namespace App\Providers;

use Core\Container;
use Core\ServiceProviderInterface;

final class PaymentServiceProvider implements ServiceProviderInterface
{
    public function register(Container $c, array $appConfig, array $dbConfig): void
    {
        $c->singleton(PaymentGateway::class, function () use ($appConfig): PaymentGateway {
            return new PaymentGateway($appConfig['payment_key'] ?? '');
        });
    }
}
CODE) ?>
        </section>

        <!-- ─────────────────── ENV ─────────────────── -->
        <section id="env" class="docs-section">
            <h2 class="docs-h2">.env &amp; Configuration</h2>
            <?php codeBlock('env', <<<'CODE'
# Application
APP_NAME="Mon Application"
APP_VERSION=2.1.2
APP_ENV=development        # development | production
APP_DEBUG=true             # true → stack trace 500 + dump utile en dev
APP_TIMEZONE=Europe/Paris
APP_CHARSET=UTF-8
APP_BASE_URL=http://localhost:8080

# Base de données
DB_DRIVER=sqlite           # sqlite | mysql
DB_DATABASE=database/app.sqlite

# Pour MySQL :
# DB_DRIVER=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=astral_db
# DB_USERNAME=root
# DB_PASSWORD=secret

# Authentification
AUTH_REGISTRATION=direct   # direct | confirm — paramétré par l'admin (1er compte)
# direct  = accès immédiat après /register
# confirm = e-mail de vérification obligatoire (mailer)

# Mailer
MAIL_DRIVER=mail           # mail | smtp
MAIL_FROM=noreply@localhost
MAIL_FROM_NAME="Astral MVC"
CODE) ?>
            <p class="docs-muted">
                Ne jamais committer le fichier <code>.env</code>. Utiliser <code>.env.example</code> comme modèle.
            </p>
        </section>

        <!-- ─────────────────── ADMIN ─────────────────── -->
        <section id="admin" class="docs-section">
            <h2 class="docs-h2">Admin — Gestion des rôles</h2>
            <p class="docs-muted">
                Interface d'administration dédiée à la gestion des rôles utilisateurs,
                accessible uniquement aux administrateurs. Toutes les routes <code>/admin/*</code>
                sont protégées par <code>AdminMiddleware</code>.
            </p>

            <!-- Routes -->
            <h3 class="docs-h3">Routes disponibles</h3>
            <div class="docs-table-wrap">
                <table class="docs-table">
                    <thead class="docs-thead">
                        <tr>
                            <th class="docs-th">Méthode</th>
                            <th class="docs-th">URI</th>
                            <th class="docs-th">Action</th>
                            <th class="docs-th">Middleware</th>
                        </tr>
                    </thead>
                    <tbody class="docs-tbody">
                        <tr><td class="docs-td docs-td--mono docs-td--accent">GET</td><td class="docs-td docs-td--mono">/admin/users</td><td class="docs-td">Tableau de bord des rôles</td><td class="docs-td docs-td--muted">AdminMiddleware</td></tr>
                        <tr><td class="docs-td docs-td--mono docs-td--warn">POST</td><td class="docs-td docs-td--mono">/admin/users/:id/role</td><td class="docs-td">Changer le rôle d'un utilisateur</td><td class="docs-td docs-td--muted">AdminMiddleware</td></tr>
                    </tbody>
                </table>
            </div>

            <!-- Sécurité -->
            <h3 class="docs-h3">Règles de sécurité</h3>
            <ul class="docs-list docs-list--plain">
                <?php foreach ([
                    ['🚫', 'Auto-modification', "Un administrateur ne peut pas modifier son propre rôle."],
                    ['🛡️', 'Dernier admin', "Le dernier administrateur ne peut pas être rétrogradé (protection anti-lockout)."],
                    ['✔️', 'Rôles valides', "Seuls les rôles définis dans <code>Role::all()</code> sont acceptés (<code>admin</code>, <code>user</code>)."],
                ] as [$icon, $title, $desc]): ?>
                <li class="docs-feature">
                    <span class="docs-feature-icon"><?= $icon ?></span>
                    <div>
                        <p class="docs-h4"><?= $title ?></p>
                        <p class="docs-muted docs-muted--xs"><?= $desc ?></p>
                    </div>
                </li>
                <?php endforeach ?>
            </ul>

            <!-- Événement -->
            <h3 class="docs-h3">Événement <code>RoleChanged</code></h3>
            <p class="docs-muted">
                Dispatché automatiquement après chaque changement de rôle.
                Écoutez-le pour journaliser, notifier ou déclencher d'autres effets de bord.
            </p>
            <?php codeBlock('php', <<<'CODE'
// app/Events/RoleChanged.php — dispatché par Admin\UserController::updateRole()
final class RoleChanged implements EventInterface
{
    public function __construct(
        public User   $user,       // Utilisateur modifié
        public string $oldRole,    // Rôle précédent
        public string $newRole,    // Nouveau rôle
        public int    $changedBy,  // ID de l'admin ayant effectué la modification
    ) {}
}

// Écouter l'événement dans AppServiceProvider :
$dispatcher->listen(RoleChanged::class, LogRoleChange::class);

// Ou avec un callable :
$dispatcher->listen(RoleChanged::class, function (RoleChanged $event): void {
    // Envoyer une notification à l'utilisateur…
});
CODE) ?>

            <!-- Navigation -->
            <h3 class="docs-h3">Navigation</h3>
            <p class="docs-muted">
                Un lien <strong>Admin</strong> apparaît automatiquement dans la barre de navigation
                pour les utilisateurs ayant le rôle <code>admin</code>. Il pointe vers
                <code>/admin/users</code> et affiche une icône bouclier.
            </p>
        </section>

        <!-- ─────────────────── RELATIONS ─────────────────── -->
        <section id="relations" class="docs-section">
            <h2 class="docs-h2">Relations entre entités — ORM léger</h2>
            <p class="docs-muted">
                Astral propose deux helpers dans <code>AbstractDao</code> pour gérer les relations <strong>has-many</strong>
                (1→N) et <strong>belongs-to</strong> (N→1) sans aucune magie : pas de lazy-loading,
                pas de proxy, des appels toujours explicites.
            </p>

            <!-- Philosophie -->
            <div class="docs-grid">
                <?php foreach ([
                    ['✅', 'Explicite', 'Les relations sont des appels de méthodes visibles dans le DAO. Aucune requête cachée.'],
                    ['✅', 'Testable', 'Pas de magie → les DAOs sont facilement mockables dans les tests.'],
                    ['✅', 'Minimaliste', 'Deux helpers suffisent : hasMany() et belongsTo().'],
                    ['❌', 'Pas de lazy-loading', 'Accéder à $article->category ne déclenche jamais de requête automatique.'],
                ] as [$icon, $title, $desc]): ?>
                <div class="docs-feature">
                    <span class="docs-feature-icon"><?= $icon ?></span>
                    <div>
                        <p class="docs-h4"><?= $title ?></p>
                        <p class="docs-muted docs-muted--xs"><?= $desc ?></p>
                    </div>
                </div>
                <?php endforeach ?>
            </div>

            <!-- hasMany -->
            <h3 class="docs-h3"><code>hasMany()</code> — relation 1→N</h3>
            <p class="docs-muted">
                Charge toutes les entités liées par une clé étrangère. Exemple : tous les articles d'une catégorie.
            </p>
            <?php codeBlock('php', <<<'CODE'
// Dans CategoryDao — une catégorie a plusieurs articles
/** @return list<Article> */
public function articlesOf(int $categoryId): array
{
    return $this->hasMany(
        relatedClass: Article::class,  // Classe à hydrater
        table:        'articles',       // Table distante
        foreignKey:   'category_id',    // Clé étrangère dans articles
        localId:      $categoryId,      // ID de la catégorie
        orderBy:      'created_at',
        direction:    'DESC',
    );
}
CODE) ?>

            <!-- belongsTo -->
            <h3 class="docs-h3"><code>belongsTo()</code> — relation N→1</h3>
            <p class="docs-muted">
                Charge l'entité parente par sa clé primaire. Exemple : la catégorie d'un article.
                Retourne <code>null</code> si la clé étrangère est <code>0</code> ou absente.
            </p>
            <?php codeBlock('php', <<<'CODE'
// Dans ArticleDao — un article appartient à une catégorie
public function categoryOf(Article $article): ?Category
{
    return $this->belongsTo(
        relatedClass: Category::class,      // Classe à hydrater
        table:        'categories',          // Table parente
        foreignId:    $article->category_id, // Valeur de la FK portée par l'article
    );
}
CODE) ?>

            <!-- Chargement combiné -->
            <h3 class="docs-h3">Chargement combiné — <code>findWith*()</code></h3>
            <p class="docs-muted">
                Convention : proposer une méthode <code>findWithRelation()</code> dans le DAO pour charger l'entité
                et ses données liées en un seul appel (pratique pour les contrôleurs).
            </p>
            <?php codeBlock('php', <<<'CODE'
// Charger une catégorie avec ses articles publiés
$result = $categoryDao->findWithArticles(categoryId: 3, status: 'published');
if ($result !== null) {
    $category = $result['category']; // Category
    $articles = $result['articles']; // list<Article>
}

// Charger un article avec sa catégorie parente
$result = $articleDao->findWithCategory(articleId: 42);
if ($result !== null) {
    $article  = $result['article'];   // Article
    $category = $result['category'];  // Category|null
}
CODE) ?>

            <!-- Convention -->
            <h3 class="docs-h3">Conventions</h3>
            <div class="docs-table-wrap">
                <table class="docs-table">
                    <thead class="docs-thead">
                        <tr>
                            <th class="docs-th">Convention</th>
                            <th class="docs-th">Exemple</th>
                        </tr>
                    </thead>
                    <tbody class="docs-tbody">
                        <tr><td class="docs-td">Méthode de relation : <code>&lt;entité&gt;Of($parent)</code></td><td class="docs-td docs-td--muted"><code>articlesOf($categoryId)</code>, <code>categoryOf($article)</code></td></tr>
                        <tr><td class="docs-td">Chargement combiné : <code>findWith&lt;Relation&gt;()</code></td><td class="docs-td docs-td--muted"><code>findWithArticles()</code>, <code>findWithCategory()</code></td></tr>
                        <tr><td class="docs-td">FK nulle → <code>null</code>, jamais d'exception</td><td class="docs-td docs-td--muted"><code>category_id = 0</code> retourne <code>null</code></td></tr>
                        <tr><td class="docs-td">Relations toujours via le DAO, jamais via le modèle</td><td class="docs-td docs-td--muted">Pas de <code>$article->getCategory()</code></td></tr>
                    </tbody>
                </table>
            </div>

            <!-- Migrations -->
            <h3 class="docs-h3">Migrations fournies</h3>
            <?php codeBlock('bash', <<<'CODE'
php bin/console migrate
# ✔ create_categories_table  (id, name, slug, created_at)
# ✔ create_articles_table    (id, category_id FK, title, slug, body, status, created_at)
CODE) ?>
        </section>

        <!-- ─────────────────── API REST ─────────────────── -->
        <section id="api" class="docs-section">
            <h2 class="docs-h2">API REST JSON</h2>
            <p class="docs-muted">
                Astral fournit une couche API complète avec un <strong>format de réponse uniforme</strong>,
                une authentification par <strong>Bearer Token</strong> et la gestion <strong>CORS</strong>.
                Les routes <code>/api/v1/*</code> sont prêtes à l'emploi.
            </p>

            <!-- Format -->
            <h3 class="docs-h3">Format de réponse uniforme</h3>
            <div class="docs-grid">
                <?php foreach ([
                    ['200 — Succès',          '{ "data": { "id": 1, "title": "..." } }'],
                    ['201 — Créé',            '{ "data": { "id": 5, "title": "..." } }'],
                    ['204 — Supprimé',        '(corps vide)'],
                    ['200 — Paginé',          '{ "data": [...], "meta": { "total": 42, "page": 1, "per_page": 15, "pages": 3 } }'],
                    ['422 — Validation',      '{ "error": { "code": "VALIDATION_ERROR", "message": "...", "details": {...} } }'],
                    ['401 — Non authentifié', '{ "error": { "code": "UNAUTHORIZED", "message": "..." } }'],
                    ['404 — Introuvable',     '{ "error": { "code": "NOT_FOUND", "message": "..." } }'],
                    ['500 — Serveur',         '{ "error": { "code": "SERVER_ERROR", "message": "..." } }'],
                ] as [$label, $body]): ?>
                <div class="docs-feature docs-feature--bordered">
                    <p class="docs-feature-label"><?= $label ?></p>
                    <code class="docs-muted docs-muted--xs"><?= htmlspecialchars($body) ?></code>
                </div>
                <?php endforeach ?>
            </div>

            <!-- Routes -->
            <h3 class="docs-h3">Routes disponibles <code class="docs-feature-icon">/api/v1/*</code></h3>
            <div class="docs-table-wrap">
                <table class="docs-table">
                    <thead class="docs-thead">
                        <tr>
                            <th class="docs-th">Méthode</th>
                            <th class="docs-th">URI</th>
                            <th class="docs-th">Action</th>
                        </tr>
                    </thead>
                    <tbody class="docs-tbody">
                        <?php foreach ([
                            ['GET',    '/api/v1/articles',        'Liste paginée (?page=N&status=published)'],
                            ['GET',    '/api/v1/articles/:id',    'Détail + catégorie (belongs-to)'],
                            ['POST',   '/api/v1/articles',        'Créer (JSON body : title, slug, body, category_id)'],
                            ['PUT',    '/api/v1/articles/:id',    'Modifier (JSON body partiel)'],
                            ['DELETE', '/api/v1/articles/:id',    'Supprimer → 204'],
                            ['GET',    '/api/v1/categories',      'Liste toutes les catégories'],
                            ['GET',    '/api/v1/categories/:id',  'Détail (?with_articles=1&status=published)'],
                        ] as [$m, $uri, $desc]):
                            $colors = ['GET' => 'docs-method-get', 'POST' => 'docs-method-post', 'PUT' => 'docs-method-put', 'DELETE' => 'docs-method-delete'];
                        ?>
                        <tr>
                            <td class="docs-td docs-td--mono docs-td--status <?= $colors[$m] ?? '' ?>"><?= $m ?></td>
                            <td class="docs-td docs-td--mono docs-td--xs"><?= $uri ?></td>
                            <td class="docs-td docs-td--muted docs-td--xs"><?= $desc ?></td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>

            <!-- Config -->
            <h3 class="docs-h3">Configuration</h3>
            <?php codeBlock('ini', <<<'CODE'
# .env
API_KEY=change-me-generate-a-secure-key
# Générer une clé sécurisée :
# php -r "echo bin2hex(random_bytes(32));"
CODE) ?>

            <!-- Exemple -->
            <h3 class="docs-h3">Appel depuis un client</h3>
            <?php codeBlock('bash', <<<'CODE'
# Lister les articles
curl -H "Authorization: Bearer <api_key>" \
     http://localhost/api/v1/articles

# Créer un article
curl -X POST \
     -H "Authorization: Bearer <api_key>" \
     -H "Content-Type: application/json" \
     -d '{"title":"Mon article","slug":"mon-article","body":"Contenu","category_id":1}' \
     http://localhost/api/v1/articles

# Catégorie avec ses articles publiés
curl -H "Authorization: Bearer <api_key>" \
     "http://localhost/api/v1/categories/1?with_articles=1&status=published"
CODE) ?>

            <!-- Créer un contrôleur API -->
            <h3 class="docs-h3">Créer un contrôleur API</h3>
            <?php codeBlock('php', <<<'CODE'
// app/Controllers/Api/PostApiController.php
final class PostApiController extends AbstractApiController
{
    public function __construct(
        private PostDao $postDao,
        private Request $request,
    ) {}

    // GET /api/v1/posts
    public function index(): JsonResponse
    {
        $result = $this->postDao->paginate(page: 1, perPage: 15);
        return $this->paginated(
            items:      array_map(fn($p) => $p->toArray(), $result['data']),
            pagination: $result,
        );
    }

    // GET /api/v1/posts/:id
    public function show(string $id): JsonResponse
    {
        $post = $this->postDao->findById((int) $id);
        return $post !== null
            ? $this->success($post->toArray())
            : $this->notFound("Post #{$id} introuvable.");
    }

    // POST /api/v1/posts — avec validation
    public function store(): JsonResponse
    {
        $v = $this->validate((array) $this->request->post(), [
            'title' => 'required|min:3|max:255',
            'body'  => 'required',
        ]);

        if ($v->fails()) {
            return $this->validationError($v->errors());
        }

        $id = $this->postDao->insert([...(array) $this->request->post(), 'created_at' => date('Y-m-d H:i:s')]);
        return $this->created($this->postDao->findById($id)?->toArray() ?? []);
    }

    // DELETE /api/v1/posts/:id
    public function destroy(string $id): Response
    {
        return $this->postDao->delete((int) $id) > 0
            ? $this->noContent()
            : $this->notFound("Post #{$id} introuvable.");
    }
}
CODE) ?>

            <!-- Middlewares -->
            <h3 class="docs-h3">Middlewares</h3>
            <div class="docs-grid">
                <div class="docs-feature docs-feature--bordered">
                    <p class="docs-h4"><code>CorsMiddleware</code></p>
                    <p class="docs-muted docs-muted--xs">Ajoute les en-têtes <code>Access-Control-*</code> et gère les requêtes <code>OPTIONS</code> preflight (204).</p>
                </div>
                <div class="docs-feature docs-feature--bordered">
                    <p class="docs-h4"><code>BearerTokenMiddleware</code></p>
                    <p class="docs-muted docs-muted--xs">Vérifie l'en-tête <code>Authorization: Bearer &lt;token&gt;</code> contre <code>API_KEY</code> dans <code>.env</code>. Retourne 401 si absent ou invalide.</p>
                </div>
            </div>
        </section>

        <!-- ─────────────────── NEW MODULE ─────────────────── -->
        <section id="new-module" class="docs-section">
            <h2 class="docs-h2">Créer un nouveau module</h2>
            <p class="docs-p">
                Exemple complet : module <strong>Article</strong> (liste, détail, création, suppression).
            </p>

            <div class="docs-stack docs-stack--lg">

                <!-- Étape 1 -->
                <div class="docs-step">
                    <div class="docs-step-num">1</div>
                    <div class="docs-step-body">
                        <h3 class="docs-h3">Migration — <code>database/migrations/</code></h3>
                        <?php codeBlock('bash', <<<'CODE'
php bin/console make:migration create_articles_table
# Génère : database/migrations/2026_03_11_100000_create_articles_table.php
# Éditez up() et down() puis :
php bin/console migrate
CODE) ?>
                    </div>
                </div>

                <!-- Étape 2 -->
                <div class="docs-step">
                    <div class="docs-step-num">2</div>
                    <div class="docs-step-body">
                        <h3 class="docs-h3">Modèle — <code>app/Models/Article.php</code></h3>
                        <?php codeBlock('php', <<<'CODE'
namespace App\Models;

final class Article
{
    public int    $id         = 0;
    public string $title      = '';
    public string $content    = '';
    public int    $user_id    = 0;
    public string $created_at = '';
}
CODE) ?>
                    </div>
                </div>

                <!-- Étape 3 -->
                <div class="docs-step">
                    <div class="docs-step-num">3</div>
                    <div class="docs-step-body">
                        <h3 class="docs-h3">DAO — <code>app/Dao/ArticleDao.php</code></h3>
                        <?php codeBlock('php', <<<'CODE'
namespace App\Dao;

use App\Models\Article;
use Database\AbstractDao;

final class ArticleDao extends AbstractDao
{
    protected function getTable(): string      { return 'articles'; }
    protected function getModelClass(): string { return Article::class; }

    // Méthodes héritées : findAll, findById, findBy, insert, update, delete, count, paginate

    public function findPublished(): array
    {
        return $this->query(
            "SELECT * FROM articles WHERE published = 1 ORDER BY created_at DESC"
        );
    }
}
CODE) ?>
                    </div>
                </div>

                <!-- Étape 4 -->
                <div class="docs-step">
                    <div class="docs-step-num">4</div>
                    <div class="docs-step-body">
                        <h3 class="docs-h3">Contrôleur — <code>app/Controllers/ArticleController.php</code></h3>
                        <?php codeBlock('php', <<<'CODE'
namespace App\Controllers;

use App\Dao\ArticleDao;
use Controller\AbstractController;
use Core\Http\Response;
use Core\Request;
use Core\Session;
use Core\View;

final class ArticleController extends AbstractController
{
    public function __construct(
        View               $view,
        private Request    $request,
        private Session    $session,
        private ArticleDao $articleDao,
    ) {
        parent::__construct($view);
    }

    public function index(): Response
    {
        $result = $this->articleDao->paginate(
            page: (int) $this->request->get('page', 1),
            perPage: 10,
        );

        return $this->render('article/index', [
            'title'    => 'Articles',
            'articles' => $result['data'],
            'pages'    => $result['pages'],
            'current'  => $result['current'],
        ]);
    }

    public function store(): Response
    {
        $v = $this->validate($this->request->post(), [
            'title'   => 'required|min:3|max:200',
            'content' => 'required|min:10',
        ]);

        if ($v->fails()) {
            return $this->render('article/create', [
                'errors' => $v->errors(),
                'old'    => $this->request->post(),
            ]);
        }

        $this->articleDao->insert([
            'title'      => trim($this->request->post('title')),
            'content'    => trim($this->request->post('content')),
            'user_id'    => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->session->flash('success', 'Article publié !');
        return $this->redirect('/articles');
    }
}
CODE) ?>
                    </div>
                </div>

                <!-- Étape 5 -->
                <div class="docs-step">
                    <div class="docs-step-num">5</div>
                    <div class="docs-step-body">
                        <h3 class="docs-h3">Enregistrer dans <code>app/Providers/AppServiceProvider.php</code></h3>
                        <?php codeBlock('php', <<<'CODE'
// Dans AppServiceProvider::register()
$container->singleton(ArticleDao::class, fn(Container $c) => new ArticleDao(
    $c->make(\PDO::class),
));

$container->bind(ArticleController::class, fn(Container $c) => new ArticleController(
    view:       $c->make(View::class),
    request:    $c->make(Request::class),
    session:    $c->make(Session::class),
    articleDao: $c->make(ArticleDao::class),
));
CODE) ?>
                    </div>
                </div>

                <!-- Étape 6 -->
                <div class="docs-step">
                    <div class="docs-step-num">6</div>
                    <div class="docs-step-body">
                        <h3 class="docs-h3">Déclarer les routes dans <code>config/routes.php</code></h3>
                        <?php codeBlock('php', <<<'CODE'
$router->group('', function (Router $r): void {
    $r->get('/articles',             ArticleController::class, 'index');
    $r->get('/articles/create',      ArticleController::class, 'create');
    $r->post('/articles',            ArticleController::class, 'store');
    $r->get('/articles/:id',         ArticleController::class, 'show');
    $r->post('/articles/:id/delete', ArticleController::class, 'destroy');
}, [AuthMiddleware::class, CsrfMiddleware::class]);
CODE) ?>
                    </div>
                </div>

                <!-- Étape 7 -->
                <div class="docs-step">
                    <div class="docs-step-num">7</div>
                    <div class="docs-step-body">
                        <h3 class="docs-h3">Créer les vues dans <code>views/article/</code></h3>
                        <p class="docs-p docs-p--sm">
                            <code>index.php</code>, <code>create.php</code>, <code>show.php</code>, <code>edit.php</code> — même pattern que les vues <code>user/</code> existantes.
                            Toujours utiliser <code>htmlspecialchars(…, ENT_QUOTES, 'UTF-8')</code> et <code>&lt;?= $csrf-&gt;field() ?&gt;</code> dans les formulaires POST.
                        </p>
                    </div>
                </div>

            </div><!-- /steps -->
        </section>

        <!-- ─────────────────── FROM SCRATCH ─────────────────── -->
        <section id="from-scratch" class="docs-section">
            <h2 class="docs-h2">Démarrer un projet from scratch</h2>
            <p class="docs-muted">
                Astral MVC est livré avec un module d'exemple complet (<strong>Article / Category</strong>)
                qui démontre les relations ORM, l'API REST JSON et les migrations.
                Pour repartir d'une base vierge, suivez les étapes ci-dessous.
            </p>

            <!-- Alerte -->
            <div class="docs-callout docs-callout-accent">
                <svg class="docs-callout-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>
                    Les fichiers <code>ApiResponse</code>, <code>AbstractApiController</code>, <code>CorsMiddleware</code>
                    et <code>BearerTokenMiddleware</code> font partie du <strong>framework</strong> (<code>src/Core/</code>)
                    et ne doivent <strong>pas</strong> être supprimés — ils servent vos propres modules API.
                </span>
            </div>

            <!-- Étapes -->
            <div class="docs-stack">

                <?php foreach ([
                    ['1', 'Supprimer les modèles d\'exemple', [
                        'app/Models/Article.php',
                        'app/Models/Category.php',
                    ]],
                    ['2', 'Supprimer les DAOs d\'exemple', [
                        'app/Dao/ArticleDao.php',
                        'app/Dao/CategoryDao.php',
                    ]],
                    ['3', 'Supprimer les contrôleurs API d\'exemple', [
                        'app/Controllers/Api/ArticleApiController.php',
                        'app/Controllers/Api/CategoryApiController.php',
                    ]],
                    ['4', 'Supprimer les migrations d\'exemple', [
                        'database/migrations/2026_03_11_000002_create_categories_table.php',
                        'database/migrations/2026_03_11_000003_create_articles_table.php',
                    ]],
                ] as [$num, $title, $files]): ?>
                <div class="docs-card">
                    <div class="docs-step-head">
                        <span class="docs-step-num docs-step-num--sm"><?= $num ?></span>
                        <h3 class="docs-h4"><?= htmlspecialchars($title) ?></h3>
                    </div>
                    <ul class="docs-list docs-list--plain">
                        <?php foreach ($files as $f): ?>
                        <li class="docs-meta-row">
                            <svg class="docs-callout-icon docs-callout-icon--danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <code><?= htmlspecialchars($f) ?></code>
                        </li>
                        <?php endforeach ?>
                    </ul>
                </div>
                <?php endforeach ?>

                <!-- Étape 5 — AppServiceProvider -->
                <div class="docs-card">
                    <div class="docs-step-head">
                        <span class="docs-step-num docs-step-num--sm">5</span>
                        <h3 class="docs-h4">Nettoyer <code>app/Providers/AppServiceProvider.php</code></h3>
                    </div>
                    <p class="docs-muted docs-muted--xs">Retirez les imports et bindings liés à Article / Category :</p>
                    <?php codeBlock('php', <<<'CODE'
// Imports à supprimer
use App\Controllers\Api\ArticleApiController;
use App\Controllers\Api\CategoryApiController;
use App\Dao\ArticleDao;
use App\Dao\CategoryDao;

// Bindings à supprimer
$container->singleton(ArticleDao::class, ...);
$container->singleton(CategoryDao::class, ...);
$container->bind(ArticleApiController::class, ...);
$container->bind(CategoryApiController::class, ...);
CODE) ?>
                </div>

                <!-- Étape 6 — routes.php -->
                <div class="docs-card">
                    <div class="docs-step-head">
                        <span class="docs-step-num docs-step-num--sm">6</span>
                        <h3 class="docs-h4">Nettoyer <code>config/routes.php</code></h3>
                    </div>
                    <p class="docs-muted docs-muted--xs">Retirez les imports et le groupe de routes <code>/api/v1</code> :</p>
                    <?php codeBlock('php', <<<'CODE'
// Imports à supprimer
use App\Controllers\Api\ArticleApiController;
use App\Controllers\Api\CategoryApiController;

// Groupe à supprimer (gardez CorsMiddleware et BearerTokenMiddleware
// pour vos propres routes API)
$router->group('/api/v1', function (Router $r): void {
    $r->get('/articles', ArticleApiController::class, 'index');
    // ...
}, [CorsMiddleware::class, BearerTokenMiddleware::class]);
CODE) ?>
                </div>

            </div><!-- /steps -->

            <!-- Récapitulatif -->
            <div class="docs-callout docs-callout-success">
                <strong>Résultat :</strong> votre application ne contient plus que le système d'auth
                (<code>User</code>, <code>AuthController</code>, <code>UserController</code>),
                les providers, et toute la couche framework dans <code>src/Core/</code>.
                Vous repartez proprement en ajoutant vos propres modules via
                <code>php bin/console make:module MonModule</code>.
            </div>
        </section>

        <!-- ─────────────────── ÉCOSYSTÈME COMPOSER ─────────────────── -->
        <section id="ecosystem" class="docs-section">
            <h2 class="docs-h2">Apps / Core / Composants</h2>
            <p class="docs-p docs-p--sm">
                Orientation produit :
                les <strong>applications</strong> s’installent via <code>composer create-project</code>,
                les <strong>composants</strong> via <code>composer require</code>,
                la fondation partagée est <code class="docs-code docs-code--xs">astral-php/astral-core</code> <strong>^2.1</strong>
                (<a href="https://github.com/astral-php/astral-core" class="docs-link" target="_blank" rel="noopener">GitHub</a>).
            </p>
            <div class="docs-grid docs-grid--3">
                <div class="docs-card docs-card--accent">
                    <p class="docs-card-title docs-card-title--accent">Applications</p>
                    <p class="docs-card-body docs-card-body--accent"><code>create-project</code> — <code>astral</code> (hub/doc) ; <strong>starter</strong> ; <strong>blog</strong> ; <strong>forum</strong> ; <strong>shop</strong> ; <strong>forge</strong> 1.0</p>
                </div>
                <div class="docs-card docs-card--ok">
                    <p class="docs-card-title docs-card-title--ok">Core</p>
                    <p class="docs-card-body docs-card-body--ok"><code>astral-core</code> <strong>^2.1</strong> —
                        <a href="https://github.com/astral-php/astral-core" class="docs-link docs-link--soft" target="_blank" rel="noopener">astral-php/astral-core</a></p>
                </div>
                <div class="docs-card docs-card--warn">
                    <p class="docs-card-title docs-card-title--warn">Composants</p>
                    <p class="docs-card-body docs-card-body--warn"><code>composer require</code> — form, vite, template, utilities, auth-extra…</p>
                </div>
            </div>
            <p class="docs-p docs-p--sm">
                Organisation
                <a href="https://github.com/astral-php" class="docs-link" target="_blank" rel="noopener">astral-php</a>
                ·
                <a href="https://packagist.org/packages/astral-php/" class="docs-link" target="_blank" rel="noopener">Packagist</a>.
            </p>
            <h3 class="docs-h3">Composants optionnels</h3>
            <div class="docs-table-wrap docs-table-wrap--card">
                <table class="docs-table">
                    <thead class="docs-thead">
                        <tr>
                            <th class="docs-th">Package</th>
                            <th class="docs-th">Rôle</th>
                            <th class="docs-th">Packagist</th>
                        </tr>
                    </thead>
                    <tbody class="docs-tbody">
                        <tr class="docs-tr docs-tr--core">
                            <td class="docs-td docs-td--mono">astral-php/astral-core</td>
                            <td class="docs-td">Moteur (HTTP, DI, router, auth, DAO, vues, CLI) — fondation <strong>^2.1</strong> (PHP 8.3+, Role enum).</td>
                            <td class="docs-td">
                                <a href="https://github.com/astral-php/astral-core" class="docs-link" target="_blank" rel="noopener">GitHub</a>
                                ·
                                <a href="https://packagist.org/packages/astral-php/astral-core" class="docs-link" target="_blank" rel="noopener">Packagist</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="docs-td docs-td--mono">astral-php/astral-form</td>
                            <td class="docs-td"><code>FormBuilder</code>, ServiceProvider, variable <code>$form</code> dans les vues, erreurs <code>Validator</code>.</td>
                            <td class="docs-td"><a href="https://packagist.org/packages/astral-php/astral-form" class="docs-link" target="_blank" rel="noopener">Packagist</a></td>
                        </tr>
                        <tr>
                            <td class="docs-td docs-td--mono">astral-php/astral-vite</td>
                            <td class="docs-td">Vite + Tailwind, <code>$vite-&gt;tags()</code> dans le layout, stubs d’intégration.</td>
                            <td class="docs-td"><a href="https://packagist.org/packages/astral-php/astral-vite" class="docs-link" target="_blank" rel="noopener">Packagist</a></td>
                        </tr>
                        <tr>
                            <td class="docs-td docs-td--mono">astral-php/astral-utilities</td>
                            <td class="docs-td">Helpers <code>Str</code> / <code>Date</code> / <code>Arr</code> (zéro dépendance).</td>
                            <td class="docs-td"><a href="https://packagist.org/packages/astral-php/astral-utilities" class="docs-link" target="_blank" rel="noopener">Packagist</a></td>
                        </tr>
                        <tr>
                            <td class="docs-td docs-td--mono">astral-php/astral-template</td>
                            <td class="docs-td">Layouts Tailwind admin / marketing + partials UI (alert, table, breadcrumb…).</td>
                            <td class="docs-td"><a href="https://packagist.org/packages/astral-php/astral-template" class="docs-link" target="_blank" rel="noopener">Packagist</a></td>
                        </tr>
                        <tr>
                            <td class="docs-td docs-td--mono">astral-php/astral-auth-extra</td>
                            <td class="docs-td">Throttling login, remember-me, journal des tentatives (fichier + DB optionnelle).</td>
                            <td class="docs-td"><a href="https://packagist.org/packages/astral-php/astral-auth-extra" class="docs-link" target="_blank" rel="noopener">Packagist</a></td>
                        </tr>
                        <tr class="docs-tr docs-tr--app">
                            <td class="docs-td docs-td--mono">astral-php/astral-starter</td>
                            <td class="docs-td">
                                <strong>Application</strong> base vierge — auth, admin, UI nova-green.
                                Voir <a href="#astral-starter" class="docs-link">section dédiée</a>.
                            </td>
                            <td class="docs-td docs-td--ok docs-td--xs">2.1.2</td>
                        </tr>
                        <tr class="docs-tr docs-tr--app">
                            <td class="docs-td docs-td--mono">astral-php/astral-blog</td>
                            <td class="docs-td">
                                <strong>Application</strong> blog — UI nova-orange.
                                Voir <a href="#astral-blog" class="docs-link">section dédiée</a>.
                            </td>
                            <td class="docs-td docs-td--ok docs-td--xs">2.0.2</td>
                        </tr>
                        <tr class="docs-tr docs-tr--app">
                            <td class="docs-td docs-td--mono">astral-php/astral-forum</td>
                            <td class="docs-td">
                                <strong>Application</strong> forum communauté — UI nova-maroon.
                                Voir <a href="#astral-forum" class="docs-link">section dédiée</a>.
                            </td>
                            <td class="docs-td docs-td--ok docs-td--xs">1.0.0</td>
                        </tr>
                        <tr class="docs-tr docs-tr--app">
                            <td class="docs-td docs-td--mono">astral-php/astral-shop</td>
                            <td class="docs-td">
                                <strong>Application</strong> boutique — UI nova-blue.
                                Voir <a href="#astral-shop" class="docs-link">section dédiée</a>.
                            </td>
                            <td class="docs-td docs-td--ok docs-td--xs">2.0.2</td>
                        </tr>
                        <tr class="docs-tr docs-tr--app">
                            <td class="docs-td docs-td--mono">astral-php/astral-forge</td>
                            <td class="docs-td">
                                <strong>Générateur / atelier</strong> — stable <strong>1.0.0</strong>, UI nova-red.
                                Voir <a href="#astral-forge" class="docs-link">section dédiée</a>.
                            </td>
                            <td class="docs-td docs-td--ok docs-td--xs">1.0.0</td>
                        </tr>
                        <tr class="docs-tr docs-tr--app">
                            <td class="docs-td docs-td--mono">astral-php/astral-extend-orm</td>
                            <td class="docs-td">Modèles enrichis (fillable, casts, accessors, relations) — Packagist.</td>
                            <td class="docs-td docs-td--ok docs-td--xs">0.1.1</td>
                        </tr>
                        <tr class="docs-tr docs-tr--app">
                            <td class="docs-td docs-td--mono">astral-php/astral-payment</td>
                            <td class="docs-td">Stripe checkout / webhooks — Packagist.</td>
                            <td class="docs-td docs-td--ok docs-td--xs">0.1.2</td>
                        </tr>
                        <tr class="docs-tr docs-tr--app">
                            <td class="docs-td docs-td--mono">astral-php/astral-debug</td>
                            <td class="docs-td">Debug bar (Collector, middleware) — Packagist.</td>
                            <td class="docs-td docs-td--ok docs-td--xs">0.1.0</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="docs-muted docs-muted--xs">
                Installation : <code class="docs-code">composer require astral-php/astral-form</code>
                (idem pour <code>astral-vite</code>, <code>astral-utilities</code>, <code>astral-template</code>, <code>astral-auth-extra</code>,
                <code>astral-extend-orm</code>, <code>astral-payment</code>, <code>astral-debug</code>),
                puis enregistrement du <code>ServiceProvider</code> dans <code>config/dependencies.php</code>.
                Cible feuille 2.1 : <strong>PHP 8.3+</strong> / <code>astral-core:^2.1</code> pour le hub et les apps officielles (composants infra encore en migration P6). Validés en sandbox locale (MailPit / Stripe test).
            </p>
        </section>

        <!-- ─────────────────── ASTRAL-STARTER ─────────────────── -->
        <section id="astral-starter" class="docs-section">
            <h2 class="docs-h2">astral-starter <span class="docs-badge docs-badge--green">2.1.2</span></h2>
            <p class="docs-p docs-p--sm">
                Application <strong>from scratch</strong> : base vierge (PHP 8.3+, <code>astral-core:^2.1</code>, UI <strong>nova-green</strong>).
                Installation :
                <code class="docs-code docs-code--xs">composer create-project astral-php/astral-starter:^2.1 mon-app</code>
                ·
                <a href="https://packagist.org/packages/astral-php/astral-starter" class="docs-link" target="_blank" rel="noopener">Packagist</a>
                ·
                <a href="https://github.com/astral-php/astral-starter" class="docs-link" target="_blank" rel="noopener">GitHub</a>.
            </p>
            <h3 class="docs-h3">Périmètre</h3>
            <ul class="docs-list">
                <li>Auth : login / register / logout (premier compte = admin)</li>
                <li>Admin : gestion des utilisateurs / rôles (Role enum)</li>
                <li>Layout nova-green + page d’accueil</li>
                <li><strong>Sans</strong> métier blog/shop/forum — socle pour apps custom ou <a href="#astral-forge" class="docs-link">Forge</a> (recettes blank)</li>
            </ul>
            <p class="docs-muted docs-muted--xs">
                Socle de <a href="#astral-blog" class="docs-link">astral-blog</a>,
                <a href="#astral-forum" class="docs-link">astral-forum</a>,
                <a href="#astral-shop" class="docs-link">astral-shop</a>.
            </p>
        </section>

        <!-- ─────────────────── ASTRAL-BLOG ─────────────────── -->
        <section id="astral-blog" class="docs-section">
            <h2 class="docs-h2">astral-blog <span class="docs-badge docs-badge--orange">2.0.2</span></h2>
            <p class="docs-p docs-p--sm">
                Application blog complète (<code>create-project</code>), UI <strong>nova-orange</strong>, core ^2.1.
                Installation :
                <code class="docs-code docs-code--xs">composer create-project astral-php/astral-blog:^2.0 mon-blog</code>
                ·
                <a href="https://packagist.org/packages/astral-php/astral-blog" class="docs-link" target="_blank" rel="noopener">Packagist</a>
                ·
                <a href="https://github.com/astral-php/astral-blog" class="docs-link" target="_blank" rel="noopener">GitHub</a>.
            </p>
            <p class="docs-callout docs-callout-warn">
                App <strong>prête à l’emploi</strong> : évoluer le métier se fait dans le code du projet.
                Ne pas confondre avec la recette Forge <code>blog-lite</code> (scaffold génératif).
            </p>

            <h3 class="docs-h3">Fonctionnalités</h3>
            <ul class="docs-list">
                <li>Auth + admin utilisateurs (hérités du starter)</li>
                <li>Posts, catégories, tags, commentaires (modération)</li>
                <li>Front <code>/blog</code> + admin CRUD</li>
            </ul>

            <h3 class="docs-h3">Démarrage</h3>
            <pre class="docs-pre"><code>composer create-project astral-php/astral-blog:^2.0 mon-blog
cd mon-blog
cp .env.example .env
php bin/console migrate
composer run serve</code></pre>
            <p class="docs-muted docs-muted--xs">
                Voir aussi <a href="#auth" class="docs-link">Auth &amp; Rôles</a>.
            </p>
        </section>

        <!-- ─────────────────── ASTRAL-FORUM ─────────────────── -->
        <section id="astral-forum" class="docs-section">
            <h2 class="docs-h2">astral-forum <span class="docs-badge docs-badge--rose">1.0.0</span></h2>
            <p class="docs-p docs-p--sm">
                Forum communauté (<code>create-project</code>), UI <strong>nova-maroon</strong>, core ^2.1 — jalon <strong>1.0.0</strong> stable.
                Installation :
                <code class="docs-code docs-code--xs">composer create-project astral-php/astral-forum:^1.0 mon-forum</code>
                ·
                <a href="https://packagist.org/packages/astral-php/astral-forum" class="docs-link" target="_blank" rel="noopener">Packagist</a>
                ·
                <a href="https://github.com/astral-php/astral-forum" class="docs-link" target="_blank" rel="noopener">GitHub</a>.
            </p>
            <p class="docs-callout docs-callout-warn">
                App <strong>prête à l’emploi</strong> (pas d’ajout de modules via Forge atelier).
            </p>
            <h3 class="docs-h3">Fonctionnalités (1.0)</h3>
            <ul class="docs-list">
                <li>Forums, sujets, messages · recherche · notifications</li>
                <li>Rôles communauté · FAQ rédacteur · setup initial</li>
                <li>UI Nova Maroon Light</li>
            </ul>
            <pre class="docs-pre"><code>composer create-project astral-php/astral-forum:^1.0 mon-forum
cd mon-forum
cp .env.example .env
php bin/console migrate</code></pre>
        </section>

        <!-- ─────────────────── ASTRAL-SHOP ─────────────────── -->
        <section id="astral-shop" class="docs-section">
            <h2 class="docs-h2">astral-shop <span class="docs-badge docs-badge--blue">2.0.2</span></h2>
            <p class="docs-p docs-p--sm">
                Boutique e-commerce (<code>create-project</code>), UI <strong>nova-blue</strong> (premier thème Nova des apps), core ^2.1.
                Installation :
                <code class="docs-code docs-code--xs">composer create-project astral-php/astral-shop:^2.0 ma_boutique</code>
                ·
                <a href="https://packagist.org/packages/astral-php/astral-shop" class="docs-link" target="_blank" rel="noopener">Packagist</a>
                ·
                <a href="https://github.com/astral-php/astral-shop" class="docs-link" target="_blank" rel="noopener">GitHub</a>.
            </p>
            <p class="docs-callout docs-callout-warn">
                App <strong>prête à l’emploi</strong> — catalogue, panier, paiements ; pas d’extension modules via Forge.
            </p>
            <h3 class="docs-h3">Fonctionnalités</h3>
            <ul class="docs-list">
                <li>Catalogue, stock, panier · worker / cache</li>
                <li>Paiements (Stripe / PayPal) · shipping (Colissimo / Mondial Relay…)</li>
            </ul>
            <pre class="docs-pre"><code>composer create-project astral-php/astral-shop:^2.0 ma_boutique
cd ma_boutique
cp .env.example .env
php bin/console migrate</code></pre>
        </section>

        <!-- ─────────────────── ASTRAL-FORGE ─────────────────── -->
        <section id="astral-forge" class="docs-section">
            <h2 class="docs-h2">astral-forge <span class="docs-badge docs-badge--done">1.0.0 stable</span></h2>
            <p class="docs-p docs-p--sm">
                Générateur et <strong>atelier</strong> Astral (UI <strong>nova-red</strong>) — contrat <strong>stable</strong>.
                Installation :
                <code class="docs-code docs-code--xs">composer create-project astral-php/astral-forge:^1.0 astral-forge</code>
                ·
                <a href="https://packagist.org/packages/astral-php/astral-forge" class="docs-link" target="_blank" rel="noopener">Packagist</a>
                ·
                <a href="https://github.com/astral-php/astral-forge" class="docs-link" target="_blank" rel="noopener">GitHub</a>.
            </p>

            <h3 class="docs-h3">Ce que fait 1.0</h3>
            <ul class="docs-list">
                <li>Wizard <code>/forge/new</code> — recettes <strong>blank</strong> · <strong>blog-lite</strong> · <strong>api-json</strong></li>
                <li><strong>Mes projets</strong> — registre, migrate / rollback, créer un module, purge</li>
                <li>Install from-scratch : <code>forge:env</code> + migrate CLI / setup web <code>/setup</code></li>
                <li>Préflight PHP + Composer · jobs async sous Apache Windows (Laragon)</li>
            </ul>
            <p class="docs-p docs-p--sm">
                Élargissement recettes / Nova-by-default = <strong>Forge next</strong> (feuille 2.2 Phase 5), pas dans le contrat 1.0.
            </p>
            <h3 class="docs-h3">Laragon</h3>
            <ul class="docs-list">
                <li>Renseigner souvent <code>FORGE_PHP_BIN</code> / <code>FORGE_COMPOSER_BIN</code> dans le <code>.env</code> (ou <code>composer forge:env</code>)</li>
                <li>Doc dépôt : README Forge · infos : <code>astral-informations/astral-forge/</code></li>
            </ul>
            <pre class="docs-pre"><code>composer create-project astral-php/astral-forge:^1.0 astral-forge
cd astral-forge
composer forge:env
composer forge:migrate
# ou UI : /setup → Installer / Migrer
composer run serve   # puis /forge</code></pre>
        </section>

        <!-- ─────────────────── EVOLUTIONS ─────────────────── -->
        <section id="evolutions" class="docs-section">
            <h2 class="docs-h2">Évolutions &amp; Backlog</h2>
            <p class="docs-muted">
                Fonctionnalités implémentées et à venir, dans l'esprit minimaliste d'Astral MVC.
            </p>

            <div class="docs-grid">
                <?php
                // [icon, titre, desc, done, priorité]
                // priorité : 'done' | 'haute' | 'moyenne' | 'basse'
                $items = [
                    ['✅', 'Migrations de base de données',  'Système de versioning du schéma DB via CLI (make:migration, migrate, rollback, status). Batches numérotés, compatible SQLite et MySQL.',                                                                  true,  'done'],
                    ['✅', 'Scaffolding — Générateur de code','Génération de Model, DAO, Controller (resource/api) et Migration en une commande. Mode interactif guidé (make:module) ou mode direct.',                                                                   true,  'done'],
                    ['✅', 'Tests unitaires',                 'PHPUnit — Validator, Container, Request, Session, Cache, Response, EventDispatcher, Router, Migrator, AbstractDao, ErrorHandler, Dumper.',                                                            true,  'done'],
                    ['✅', 'Events & Listeners',              'EventDispatcher synchrone : listen (classe/callable), dispatch, subscribe. UserRegistered → SendWelcomeEmail + LogUserActivity. UserLoggedIn → LogUserActivity.',                                         true,  'done'],
                    ['✅', 'Gestion des rôles admin',        'Admin\UserController, RoleChanged event, LogRoleChange listener. Interface /admin/users avec protections anti-lockout. Navigation admin dans la barre de nav.',                      true,  'done'],
                    ['✅', 'API REST JSON',                  'ApiResponse (enveloppe data/error/meta), AbstractApiController, CorsMiddleware, BearerTokenMiddleware. Routes /api/v1/*. Exemples : Article CRUD + Category.',                          true,  'done'],
                    ['✅', 'ErrorHandler & dump/dd',         'Handlers globaux, pages 403/404/500 debug-aware, dump() / dd(). PHP 8.3+.',                                                                                                  true,  'done'],
                    ['✅', 'Écosystème astral-*',           'Packagist : form, vite, utilities, template, auth-extra, extend-orm, payment, paypal, shipping, worker, testing, debug, cache, twide…',                                                                                    true,  'done'],
                    ['✅', 'astral-auth-extra (0.1.0)',     'Throttling, remember-me, journal login. Package optionnel.',                                                                                                                                true,  'done'],
                    ['✅', 'astral-core (^2.1)',            'Package astral-php/astral-core ^2.1 — PHP 8.3+, Role enum, Cache. Hub astral 2.1.2.',                                                                              true,  'done'],
                    ['✅', 'astral-starter (app)',          '2.1.2 — create-project : auth, admin, UI nova-green.',                                                                                                                    true,  'done'],
                    ['✅', 'astral-forum (app)',            '1.0.0 — forums, FAQ, setup, UI nova-maroon — stable.',                                                                                                                    true,  'done'],
                    ['✅', 'astral-blog (app)',             '2.0.2 — blog complet, UI nova-orange.',                                                                                                                    true,  'done'],
                    ['✅', 'astral-shop (app)',             '2.0.2 — e-commerce, worker/cache, PayPal/shipping, UI nova-blue.',                                                                                                  true,  'done'],
                    ['✅', 'astral-forge 1.0.0 (stable)',   'Atelier Mes projets · migrate · module · install from-scratch · recettes blank/blog-lite/api-json (nova-red).',                                                                                                  true,  'done'],
                    ['🧭', 'Forge next (feuille 2.2 P5)',   'Recettes Nova-by-default · catalogue apps étendu — après stabilité starter/migrations.',                                                                                                                     false, 'moyenne'],
                    ['📚', 'Hub = Astral Docs',             'Rôle recentré (référence technique) · website = doc MVP + tutos. Sync versions à chaque jalon.',                                                                                                                     true,  'done'],
                    ['✅', 'astral-paypal / shipping',      'PayPal Orders v2 · shipping barèmes Colissimo/MR (packages dédiés).',                                                                                                  true,  'done'],
                    ['✅', 'astral-extend-orm / payment / debug', 'ORM léger, Stripe payment, debug — Packagist + sandbox.',                                                                                                                true,  'done'],
                    ['✅', 'astral-testing 0.1',             'HttpTestCase, factories, fakes — Packagist.',                                                                                                  true,  'done'],
                    ['✅', 'astral-worker (queue)',          'File DB/Redis/sync, jobs mail/PDF — utilisé par astral-shop.',                                                                                                                                true,  'done'],
                    ['🌍', 'Internationalisation',            'i18n minimaliste PHP/JSON, locale par session.',                                                                                                                     false, 'moyenne'],
                    ['📊', 'Dashboard admin',                'Back-office générique (entités, stats, rôles).',                                                                                                                   false, 'moyenne'],
                    ['🔒', 'OAuth / Social login',           'Google/GitHub via adapter léger.',                                                                                                                       false, 'basse'],
                    ['🔌', 'WebSockets',                     'Temps réel — hors minimalisme MVP.',                                                                                                                    false, 'basse'],
                    ['✅', 'ORM léger — Relations',           'hasMany() + belongsTo() dans AbstractDao — relations explicites.',      true,  'done'],
                    ['✅', 'Assets pipeline (Vite)',        'Package astral-vite : Vite, Tailwind, manifest.',                                                                                                                                     true,  'done'],
                ];

                $priorityBadge = [
                    'done'    => ['docs-badge docs-badge--done',     'Implémenté'],
                    'haute'   => ['docs-badge docs-badge--high',     '🔴 Priorité haute'],
                    'moyenne' => ['docs-badge docs-badge--medium',   '🟡 Priorité moyenne'],
                    'basse'   => ['docs-badge docs-badge--low',      '🟢 Priorité basse'],
                ];

                foreach ($items as [$icon, $titre, $desc, $done, $prio]):
                    [$badgeClass, $badgeLabel] = $priorityBadge[$prio];
                ?>
                <div class="docs-card docs-card--backlog <?= $done ? 'docs-card--done' : '' ?>">
                    <span class="docs-card-badge <?= $badgeClass ?>">
                        <?= $badgeLabel ?>
                    </span>
                    <div class="docs-card-icon"><?= $icon ?></div>
                    <h3 class="docs-h4 <?= $done ? 'docs-h4--done' : '' ?>"><?= htmlspecialchars($titre) ?></h3>
                    <p class="docs-muted docs-muted--xs <?= $done ? 'docs-muted--done' : '' ?>"><?= htmlspecialchars($desc) ?></p>
                </div>
                <?php endforeach ?>
            </div>
        </section>

    </div><!-- /content -->
</div><!-- /docs-layout -->
