<?php

use App\Security\Csrf;

/**
 * Book management: all books with links to edit or delete them.
 *
 * @var list<App\Model\Book> $books
 * @var string|null          $success
 * @var string|null          $successLink
 * @var App\Security\Csrf    $csrf
 */
$count = count($books);
?>
<div class="page-header">
    <div>
        <p class="eyebrow">Katalog · správa</p>
        <h1 class="page-title">Správa knih</h1>
        <p class="muted"><?= $count ?> <?= czech_plural($count, 'kniha', 'knihy', 'knih') ?> v katalogu</p>
    </div>
    <a class="button button--primary" href="/admin/kniha/nova">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        Přidat knihu
    </a>
</div>

<?php if ($success !== null): ?>
    <div class="alert alert--success" role="status">
        <?= e($success) ?>
        <?php if ($successLink !== null): ?>
            <a href="<?= e($successLink) ?>">Zobrazit v katalogu</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if ($books === []): ?>
    <div class="empty-state">
        <p>Katalog je zatím prázdný. <a href="/admin/kniha/nova">Přidejte knihu</a> nebo <a href="/admin/import">importujte books.json</a>.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="book-table books-admin">
            <thead>
                <tr>
                    <th scope="col">Název</th>
                    <th scope="col">Autor</th>
                    <th scope="col" class="book-table__number">Rok</th>
                    <th scope="col">Hodnocení</th>
                    <th scope="col" class="books-admin__actions">Akce</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <th scope="row"><?= e($book->title) ?></th>
                        <td><?= e($book->author) ?></td>
                        <td class="book-table__number"><?= $book->year ?></td>
                        <td>
                            <?php if ($book->rating !== null): ?>
                                <span class="books-admin__star" aria-hidden="true">★</span> <?= format_rating($book->rating) ?>
                            <?php else: ?>
                                <span class="muted">–</span>
                            <?php endif; ?>
                        </td>
                        <td class="books-admin__actions">
                            <a class="button button--outline button--small" href="/admin/kniha/<?= $book->id ?>/upravit">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                                Upravit<span class="visually-hidden"> knihu <?= e($book->title) ?></span>
                            </a>
                            <!-- data-confirm: admin-books.js asks before the form is sent -->
                            <form method="post" action="/admin/kniha/<?= $book->id ?>/smazat" data-confirm="Opravdu smazat knihu „<?= e($book->title) ?>“? Tuto akci nelze vrátit.">
                                <input type="hidden" name="<?= Csrf::FIELD ?>" value="<?= e($csrf->token()) ?>">
                                <button class="button button--danger button--small" type="submit">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
                                    Smazat<span class="visually-hidden"> knihu <?= e($book->title) ?></span>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<script type="module" src="<?= asset('/assets/js/admin-books.js') ?>"></script>
