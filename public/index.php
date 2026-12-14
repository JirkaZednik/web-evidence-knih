<?php

declare(strict_types=1);

use App\Controller\CatalogController;
use App\Database;
use App\Http\NotFoundException;
use App\Http\Router;
use App\Repository\BookRepository;
use App\View\View;

// Front controller – every request except static files ends up here.
require dirname(__DIR__) . '/vendor/autoload.php';

$view = new View(dirname(__DIR__) . '/templates');

try {
    $books = new BookRepository(Database::connectFromEnvironment());
    $catalog = new CatalogController($books, $view);

    $router = new Router();
    $router->get('/', $catalog->index(...));
    $router->get('/kniha/{id}', fn (string $id): string => $catalog->show((int) $id));

    echo $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (NotFoundException) {
    http_response_code(404);
    echo $view->render('errors/404', ['title' => 'Stránka nenalezena']);
} catch (Throwable $exception) {
    // Details go to the container log, the visitor sees a friendly page
    error_log((string) $exception);
    http_response_code(500);
    echo $view->render('errors/500', ['title' => 'Chyba serveru']);
}
