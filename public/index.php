<?php

declare(strict_types=1);

use App\Controller\AuthController;
use App\Controller\BookController;
use App\Controller\CatalogController;
use App\Controller\ImportController;
use App\Database;
use App\Env;
use App\Http\NotFoundException;
use App\Http\Response;
use App\Http\Router;
use App\Http\Session;
use App\Import\BookImporter;
use App\Repository\BookRepository;
use App\Security\Auth;
use App\Security\Csrf;
use App\Validation\BookValidator;
use App\View\View;

// Front controller – every request except static files ends up here.
require dirname(__DIR__) . '/vendor/autoload.php';

$view = new View(dirname(__DIR__) . '/templates');
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

try {
    // Only the administration needs a session, public pages stay cookie-free
    $session = str_starts_with($uri, '/admin') ? Session::start() : new Session();
    $auth = new Auth($session, Env::get('ADMIN_USERNAME'), Env::get('ADMIN_PASSWORD_HASH'));
    $csrf = new Csrf($session);
    $view->share(['auth' => $auth, 'csrf' => $csrf]);

    // Every POST form must carry a valid CSRF token
    if ($method === 'POST' && !$csrf->isValid($_POST[Csrf::FIELD] ?? null)) {
        http_response_code(400);
        echo $view->render('errors/csrf', ['title' => 'Platnost formuláře vypršela']);

        return;
    }

    // Wraps an administration handler so it is reachable only after login
    $admin = static fn (callable $handler): callable => static function (mixed ...$args) use ($auth, $handler): string {
        if (!$auth->isLoggedIn()) {
            Response::redirect('/admin/prihlaseni');
        }

        return $handler(...$args);
    };

    $books = new BookRepository(Database::connectFromEnvironment());
    $catalog = new CatalogController($books, $view);
    $authController = new AuthController($auth, $session, $view);
    $validator = new BookValidator((int) date('Y'));
    $bookController = new BookController($books, $validator, $session, $view);
    $importController = new ImportController(
        new BookImporter($books, $validator),
        $session,
        $view,
        dirname(__DIR__) . '/data/books.json',
    );

    $router = new Router();

    // Public part
    $router->get('/', $catalog->index(...));
    $router->get('/kniha/{id}', fn (string $id): string => $catalog->show((int) $id));

    // Administration
    $router->get('/admin/prihlaseni', $authController->showLogin(...));
    $router->post('/admin/prihlaseni', $authController->login(...));
    $router->post('/admin/odhlaseni', $admin($authController->logout(...)));
    $router->get('/admin', $admin(fn (): never => Response::redirect('/admin/knihy')));
    $router->get('/admin/knihy', $admin($bookController->index(...)));
    $router->get('/admin/kniha/nova', $admin($bookController->create(...)));
    $router->post('/admin/kniha/nova', $admin($bookController->store(...)));
    $router->get('/admin/kniha/{id}/upravit', $admin($bookController->edit(...)));
    $router->post('/admin/kniha/{id}/upravit', $admin($bookController->update(...)));
    $router->post('/admin/kniha/{id}/smazat', $admin($bookController->delete(...)));
    $router->get('/admin/import', $admin($importController->show(...)));
    $router->post('/admin/import/pripraveny', $admin($importController->importBundled(...)));
    $router->post('/admin/import/soubor', $admin($importController->importUpload(...)));

    echo $router->dispatch($method, $uri);
} catch (NotFoundException) {
    http_response_code(404);
    echo $view->render('errors/404', ['title' => 'Stránka nenalezena']);
} catch (Throwable $exception) {
    // Details go to the container log, the visitor sees a friendly page
    error_log((string) $exception);
    http_response_code(500);
    echo $view->render('errors/500', ['title' => 'Chyba serveru']);
}
