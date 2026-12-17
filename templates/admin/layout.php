<?php
/**
 * Administration layout with the sidebar navigation.
 *
 * @var string $title
 * @var string $content
 * @var string $activeNav Path of the current section, highlights the menu item
 * @var App\Security\Auth $auth
 * @var App\Security\Csrf $csrf
 */
// Path => [label, SVG icon paths]
$navItems = [
    '/admin/knihy' => ['Správa knih', '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>'],
    '/admin/kniha/nova' => ['Přidat knihu', '<path d="M12 5v14M5 12h14"/>'],
    '/admin/import' => ['Import books.json', '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5M12 15V3"/>'],
    '/' => ['Veřejný katalog', '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/>'],
];
?>
<!doctype html>
<html lang="cs">
<head>
    <?= $this->partial('partials/head', ['title' => $title, 'noindex' => true]) ?>
</head>
<body class="admin">
    <aside class="admin__sidebar">
        <a class="brand" href="/admin">
            <span class="brand__mark" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4h6a4 4 0 0 1 4 4v12a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v12a3 3 0 0 1 3-3h7z"/></svg>
            </span>
            <span class="brand__name">Administrace</span>
        </a>

        <div class="admin__user">
            <span>Přihlášen: <strong><?= e($auth->username()) ?></strong></span>
            <form method="post" action="/admin/odhlaseni">
                <input type="hidden" name="<?= App\Security\Csrf::FIELD ?>" value="<?= e($csrf->token()) ?>">
                <button class="link-button" type="submit">Odhlásit</button>
            </form>
        </div>

        <nav class="admin-nav" aria-label="Administrace">
            <?php foreach ($navItems as $href => [$label, $icon]): ?>
                <a class="admin-nav__link" href="<?= $href ?>"<?= $href === $activeNav ? ' aria-current="page"' : '' ?>>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icon ?></svg>
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>

    </aside>

    <main class="admin__main">
        <div class="admin__content">
            <?= $content ?>
        </div>
    </main>
</body>
</html>
