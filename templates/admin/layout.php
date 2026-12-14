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
$navItems = [
    '/admin/kniha/nova' => 'Přidat knihu',
    '/admin/import' => 'Import books.json',
];
?>
<!doctype html>
<html lang="cs">
<head>
    <?= $this->partial('partials/head', ['title' => $title]) ?>
</head>
<body class="admin">
    <aside class="admin__sidebar">
        <a class="brand" href="/admin">
            <span class="brand__mark" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4h6a4 4 0 0 1 4 4v12a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v12a3 3 0 0 1 3-3h7z"/></svg>
            </span>
            <span class="brand__name">Administrace</span>
        </a>

        <nav class="admin-nav" aria-label="Administrace">
            <?php foreach ($navItems as $href => $label): ?>
                <a class="admin-nav__link" href="<?= $href ?>"<?= $href === $activeNav ? ' aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
            <a class="admin-nav__link" href="/">Veřejný katalog</a>
        </nav>

        <div class="admin__user">
            <span>Přihlášen: <strong><?= e($auth->username()) ?></strong></span>
            <form method="post" action="/admin/odhlaseni">
                <input type="hidden" name="<?= App\Security\Csrf::FIELD ?>" value="<?= e($csrf->token()) ?>">
                <button class="link-button" type="submit">Odhlásit</button>
            </form>
        </div>
    </aside>

    <main class="admin__main">
        <?= $content ?>
    </main>
</body>
</html>
