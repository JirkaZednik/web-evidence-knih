<?php

use App\View\Cover;

/**
 * Book detail.
 *
 * @var App\Model\Book $book
 */
$colors = Cover::colors($book->title);
?>
<main class="container detail">
    <a class="back-link" href="/">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Zpět na katalog
    </a>

    <article class="detail__layout">
        <div class="cover cover--large" style="--cover-bg: <?= $colors['background'] ?>; --cover-text: <?= $colors['text'] ?>" aria-hidden="true">
            <span class="cover__author"><?= e($book->author) ?></span>
            <span class="cover__title"><?= e($book->title) ?></span>
        </div>

        <div class="detail__content">
            <p class="eyebrow"><?= $book->year ?></p>
            <h1 class="detail__title"><?= e($book->title) ?></h1>
            <p class="detail__author"><?= e($book->author) ?></p>

            <?php if ($book->rating !== null): ?>
                <?= $this->partial('partials/rating-stars', ['rating' => $book->rating]) ?>
            <?php endif; ?>

            <dl class="facts">
                <div class="facts__item">
                    <dt>Rok vydání</dt>
                    <dd><?= $book->year ?></dd>
                </div>
                <div class="facts__item">
                    <dt>Autor</dt>
                    <dd><?= e($book->author) ?></dd>
                </div>
                <div class="facts__item">
                    <dt>Hodnocení</dt>
                    <dd><?= $book->rating !== null ? format_rating($book->rating) . ' / 5' : 'Bez hodnocení' ?></dd>
                </div>
            </dl>

            <section class="detail__annotation">
                <h2>Anotace</h2>
                <?php if ($book->annotation !== null && $book->annotation !== ''): ?>
                    <p><?= nl2br(e($book->annotation)) ?></p>
                <?php else: ?>
                    <p class="muted">Anotace zatím není k dispozici.</p>
                <?php endif; ?>
            </section>
        </div>
    </article>
</main>
