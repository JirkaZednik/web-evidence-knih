<?php

use App\View\Cover;

/**
 * Book card used in the catalog grid and in the "top rated" section. The whole card links to the detail.
 *
 * @var App\Model\Book $book
 * @var int|null       $rank Position in the "top rated" section
 */
$colors = Cover::colors($book->title);
$stars = $book->rating !== null ? (int) round($book->rating) : 0;
?>
<a class="book-card" href="/kniha/<?= $book->id ?>">
    <span class="cover cover--small" style="--cover-bg: <?= $colors['background'] ?>; --cover-text: <?= $colors['text'] ?>" aria-hidden="true">
        <span class="cover__title"><?= e($book->title) ?></span>
    </span>
    <span class="book-card__body">
        <?php if (isset($rank)): ?>
            <span class="rank"><span class="visually-hidden">Pořadí </span><?= $rank ?></span>
        <?php endif; ?>
        <span class="book-card__title"><?= e($book->title) ?></span>
        <span class="book-card__author"><?= e($book->author) ?></span>
        <?php if ($book->annotation !== null): ?>
            <span class="book-card__annotation"><?= e($book->annotation) ?></span>
        <?php endif; ?>
        <span class="book-card__meta">
            <span class="chip"><?= $book->year ?></span>
            <?php if ($book->rating !== null): ?>
                <span class="book-card__rating">
                    <span class="book-card__stars" aria-hidden="true"><?= str_repeat('★', $stars) . str_repeat('☆', 5 - $stars) ?></span>
                    <span class="visually-hidden">Hodnocení</span>
                    <?= format_rating($book->rating) ?>
                </span>
            <?php endif; ?>
        </span>
    </span>
    <svg class="book-card__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
</a>
