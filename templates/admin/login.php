<?php
/**
 * Login page – a standalone document with its own split layout (no admin sidebar).
 *
 * @var string      $title
 * @var string|null $error
 * @var string|null $notice
 * @var string      $username Previously entered username
 * @var App\Security\Csrf $csrf
 */
?>
<!doctype html>
<html lang="cs">
<head>
    <?= $this->partial('partials/head', ['title' => $title, 'noindex' => true]) ?>
</head>
<body class="auth-page">
    <aside class="auth-page__aside">
        <a class="brand" href="/">
            <span class="brand__mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4h6a4 4 0 0 1 4 4v12a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v12a3 3 0 0 1 3-3h7z"/></svg>
            </span>
            <span class="brand__name">Knihovna</span>
        </a>
        <!-- Decorative book spines -->
        <div class="auth-page__books" aria-hidden="true">
            <span></span><span></span><span></span><span></span>
        </div>
        <div class="auth-page__claim">
            <p class="auth-page__claim-title">Správa katalogu<br>na jednom místě.</p>
            <p>Přidávejte nové knihy a hromadně je importujte ze souboru books.json.</p>
        </div>
    </aside>

    <main class="auth-page__main">
        <form class="auth-form" method="post" action="/admin/prihlaseni">
            <div>
                <h1 class="auth-form__title">Přihlášení</h1>
                <p class="muted">Vstup do administrace evidence knih.</p>
            </div>

            <?php if ($notice !== null): ?>
                <p class="alert alert--success" role="status"><?= e($notice) ?></p>
            <?php endif; ?>
            <?php if ($error !== null): ?>
                <p class="alert alert--error" role="alert"><?= e($error) ?></p>
            <?php endif; ?>

            <input type="hidden" name="<?= App\Security\Csrf::FIELD ?>" value="<?= e($csrf->token()) ?>">

            <label class="field">
                <span class="field__label">Uživatelské jméno</span>
                <input class="field__input" type="text" name="username" value="<?= e($username) ?>" autocomplete="username" required autofocus>
            </label>
            <label class="field">
                <span class="field__label">Heslo</span>
                <input class="field__input" type="password" name="password" autocomplete="current-password" required>
            </label>

            <button class="button button--primary button--block" type="submit">Přihlásit se</button>
            <a class="back-link" href="/">← Zpět do katalogu</a>
        </form>
    </main>
</body>
</html>
