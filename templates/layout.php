<?php
/**
 * Public page layout.
 *
 * @var string      $title       Page title
 * @var string|null $description Meta description (falls back to a generic one)
 * @var string      $content     Rendered page HTML
 * @var bool|null   $printable   Shows the "print list" button (catalog only)
 */
?>
<!doctype html>
<html lang="cs">
<head>
    <?= $this->partial('partials/head', ['title' => $title, 'description' => $description ?? null]) ?>
</head>
<body class="site">
    <header class="site-header">
        <div class="container site-header__inner">
            <a class="brand" href="/">
                <span class="brand__mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4h6a4 4 0 0 1 4 4v12a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v12a3 3 0 0 1 3-3h7z"/></svg>
                </span>
                <span class="brand__name">Knihovna</span>
            </a>
            <nav class="site-header__nav" aria-label="Hlavní navigace">
                <?php if ($printable ?? false): ?>
                    <button class="button button--outline" type="button" data-print hidden>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                        Tisk seznamu
                    </button>
                <?php endif; ?>
                <a class="button button--light" href="/admin">Administrace</a>
            </nav>
        </div>
    </header>

    <?= $content ?>

    <footer class="site-footer">
        <div class="container">Evidence knih</div>
    </footer>
</body>
</html>
