<?php

use App\View\Cover;

/**
 * Compact book card in the "all books" list: exactly the data from the assignment
 * (title, author, year). Only the title is a link; CSS stretches it over the whole card.
 *
 * @var App\Model\Book $book
 */
$colors = Cover::colors($book->title);
?>
<article class="book-card book-card--compact">
    <span class="cover cover--small" style="--cover-bg: <?= $colors['background'] ?>; --cover-text: <?= $colors['text'] ?>" aria-hidden="true"></span>
    <div class="book-card__body">
        <h3 class="book-card__title">
            <a class="book-card__link" href="/kniha/<?= $book->id ?>"><?= e($book->title) ?></a>
        </h3>
        <span class="book-card__author"><?= e($book->author) ?></span>
    </div>
    <span class="chip"><?= $book->year ?></span>
    <svg class="book-card__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
</article>
