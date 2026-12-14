<?php

declare(strict_types=1);

// Front controller – všechny požadavky (kromě statických souborů) vedou sem.
require dirname(__DIR__) . '/vendor/autoload.php';

// Dočasná stránka ověřující, že kontejner běží. V dalších krocích ji nahradí router.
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
    <p>Aplikace běží na PHP <?= PHP_VERSION ?>.</p>
</body>
</html>
