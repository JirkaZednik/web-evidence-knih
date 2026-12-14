<?php

use App\View\Cover;

/**
 * Book catalog. The grid is the default view, the table is used for the table view and printing.
 *
 * @var list<App\Model\Book> $books
 */
?>
<section class="hero">
    <div class="container hero__inner">
        <div class="hero__heading">
            <div>
                <p class="eyebrow">Katalog</p>
                <h1 class="hero__title">Evidence knih</h1>
                <p class="hero__lead">Prohlížejte knihy v katalogu. Kliknutím na titul zobrazíte anotaci a hodnocení.</p>
            </div>
            <p class="hero__count"><strong><?= count($books) ?></strong> <?= czech_plural(count($books), 'titul', 'tituly', 'titulů') ?> v katalogu</p>
        </div>

        <?php if ($books !== []): ?>
            <!-- Filtering and sorting run in the browser, so the toolbar is revealed by JavaScript -->
            <div class="toolbar" data-catalog-toolbar hidden>
                <label class="search">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <span class="visually-hidden">Hledat</span>
                    <input class="search__input" type="search" placeholder="Hledat podle názvu nebo autora…" data-catalog-search>
                </label>
                <label class="select">
                    Řadit
                    <select class="select__input" data-catalog-sort>
                        <option value="title">Název A–Z</option>
                        <option value="author">Autor A–Z</option>
                        <option value="year-desc">Nejnovější</option>
                        <option value="rating-desc">Nejlépe hodnocené</option>
                    </select>
                </label>
                <div class="view-switch" role="group" aria-label="Zobrazení">
                    <button class="view-switch__button" type="button" data-catalog-view="grid" aria-pressed="true" aria-label="Zobrazit jako mřížku">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    </button>
                    <button class="view-switch__button" type="button" data-catalog-view="table" aria-pressed="false" aria-label="Zobrazit jako tabulku">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<main class="container catalog" data-catalog data-view="grid">
    <?php if ($books === []): ?>
        <div class="empty-state">
            <p class="empty-state__title">Katalog je zatím prázdný</p>
            <p>Knihy přidáte v administraci – <a href="/admin/kniha/nova">ručně</a> nebo <a href="/admin/import">importem souboru books.json</a>.</p>
        </div>
    <?php else: ?>
        <ul class="book-grid">
            <?php foreach ($books as $book): ?>
                <?php $colors = Cover::colors($book->title) ?>
                <li class="book-grid__item" data-book data-title="<?= e($book->title) ?>" data-author="<?= e($book->author) ?>" data-year="<?= $book->year ?>" data-rating="<?= $book->rating ?? 0 ?>">
                    <a class="book-card" href="/kniha/<?= $book->id ?>">
                        <span class="cover" style="--cover-bg: <?= $colors['background'] ?>; --cover-text: <?= $colors['text'] ?>" aria-hidden="true">
                            <span class="cover__author"><?= e($book->author) ?></span>
                            <span class="cover__title"><?= e($book->title) ?></span>
                        </span>
                        <span class="book-card__body">
                            <span class="book-card__title"><?= e($book->title) ?></span>
                            <span class="book-card__author"><?= e($book->author) ?></span>
                            <span class="book-card__meta">
                                <span class="chip"><?= $book->year ?></span>
                                <?php if ($book->rating !== null): ?>
                                    <span class="rating-badge">
                                        <span class="visually-hidden">Hodnocení</span>
                                        <?= format_rating($book->rating) ?>
                                    </span>
                                <?php endif; ?>
                            </span>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Shown only when printing (see pages/_print.scss) -->
        <header class="print-header">
            <p class="print-header__brand">Knihovna · seznam knih</p>
            <h2 class="print-header__title">Evidence knih</h2>
            <p class="print-header__meta">
                Vytištěno <?= date('j. n. Y') ?> · Počet titulů: <span data-print-count><?= count($books) ?></span>
            </p>
        </header>

        <div class="table-wrap">
            <table class="book-table">
                <caption class="visually-hidden">Seznam knih</caption>
                <thead>
                    <tr>
                        <th scope="col">Název</th>
                        <th scope="col">Autor</th>
                        <th scope="col" class="book-table__number">Rok vydání</th>
                        <th scope="col" class="book-table__number book-table__rating">Hodnocení</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr data-book data-title="<?= e($book->title) ?>" data-author="<?= e($book->author) ?>" data-year="<?= $book->year ?>" data-rating="<?= $book->rating ?? 0 ?>">
                            <th scope="row"><a href="/kniha/<?= $book->id ?>"><?= e($book->title) ?></a></th>
                            <td><?= e($book->author) ?></td>
                            <td class="book-table__number"><?= $book->year ?></td>
                            <td class="book-table__number book-table__rating"><?= $book->rating !== null ? format_rating($book->rating) : '–' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p class="empty-state" data-catalog-empty hidden>Žádná kniha neodpovídá hledání.</p>
    <?php endif; ?>
</main>

<script type="module" src="/assets/js/catalog.js"></script>
