<?php

declare(strict_types=1);

use App\Database;
use App\Repository\BookRepository;

// Front controller – every request except static files ends up here.
require dirname(__DIR__) . '/vendor/autoload.php';

// Temporary page confirming the database connection. Replaced by the router in a later step.
$bookCount = count((new BookRepository(Database::connectFromEnvironment()))->findAll());
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Evidence knih</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <h1>Evidence knih</h1>
    <p>Aplikace běží na PHP <?= PHP_VERSION ?>, databáze je připojená. Počet knih: <?= $bookCount ?>.</p>
</body>
</html>
