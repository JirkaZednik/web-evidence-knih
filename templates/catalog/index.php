<?php
/**
 * Book catalog. The grid is the default view, the table is used for the table view and printing.
 *
 * @var list<App\Model\Book> $books
 * @var list<App\Model\Book> $topRated
 */
?>
<main>
    <section class="hero">
        <div class="container hero__inner">
            <div class="hero__heading">
                <div>
                    <p class="eyebrow">Katalog</p>
                    <h1 class="hero__title">Evidence knih</h1>
                    <p class="hero__lead">Prohlížejte knihy v katalogu. Kliknutím na knihu zobrazíte celou anotaci a podrobnosti.</p>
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
                        <span class="select__label">Řadit</span>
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

    <div class="container catalog" data-catalog data-view="grid">
        <?php if ($books === []): ?>
            <div class="empty-state">
                <p class="empty-state__title">Katalog je zatím prázdný</p>
                <p>Knihy přidáte v administraci – <a href="/admin/kniha/nova">ručně</a> nebo <a href="/admin/import">importem souboru books.json</a>.</p>
            </div>
        <?php else: ?>
            <?php if ($topRated !== []): ?>
                <section class="featured" aria-labelledby="featured-title" data-catalog-featured>
                    <div class="featured__heading">
                        <h2 class="section-title" id="featured-title">Nejlépe hodnocené</h2>
                        <span class="featured__hint" aria-hidden="true">posuňte →</span>
                    </div>
                    <ol class="featured__list">
                        <?php foreach ($topRated as $index => $book): ?>
                            <li><?= $this->partial('partials/book-card', ['book' => $book, 'rank' => $index + 1]) ?></li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            <?php endif; ?>

            <div class="section-heading">
                <h2 class="section-title">Všechny knihy</h2>
                <span class="muted" data-catalog-count><?= count($books) ?> <?= czech_plural(count($books), 'titul', 'tituly', 'titulů') ?></span>
            </div>

            <ul class="book-grid">
                <?php foreach ($books as $book): ?>
                    <li data-book data-title="<?= e($book->title) ?>" data-author="<?= e($book->author) ?>" data-year="<?= $book->year ?>" data-rating="<?= $book->rating ?? 0 ?>">
                        <?= $this->partial('partials/book-card-compact', ['book' => $book]) ?>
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): ?>
                            <tr data-book data-title="<?= e($book->title) ?>" data-author="<?= e($book->author) ?>" data-year="<?= $book->year ?>" data-rating="<?= $book->rating ?? 0 ?>">
                                <th scope="row"><a href="/kniha/<?= $book->id ?>"><?= e($book->title) ?></a></th>
                                <td><?= e($book->author) ?></td>
                                <td class="book-table__number"><?= $book->year ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <p class="empty-state" data-catalog-empty role="status" hidden>Žádná kniha neodpovídá hledání.</p>
        <?php endif; ?>
    </div>
</main>

<script type="module" src="<?= asset('/assets/js/catalog.js') ?>"></script>
