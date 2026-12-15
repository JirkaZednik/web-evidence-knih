<?php
/**
 * Shared <head> content for all layouts.
 *
 * @var string      $title       Page title
 * @var string|null $description Meta description for search results
 * @var bool|null   $noindex     Keeps the page out of search engines (administration)
 */
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> – Evidence knih</title>
<meta name="description" content="<?= e($description ?? 'Katalog knih s vyhledáváním, detailem knihy a tiskem seznamu.') ?>">
<?php if ($noindex ?? false): ?>
    <meta name="robots" content="noindex">
<?php endif; ?>
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= asset('/assets/css/main.css') ?>">
