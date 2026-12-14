<?php
/**
 * Five stars filled according to the rating (rounded to whole stars).
 *
 * @var float $rating 0–5
 */
$filled = (int) round($rating);
?>
<div class="rating">
    <span class="rating__stars" role="img" aria-label="Hodnocení <?= format_rating($rating) ?> z 5">
        <?php for ($star = 1; $star <= 5; $star++): ?>
            <svg class="rating__star<?= $star <= $filled ? ' rating__star--filled' : '' ?>" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>
        <?php endfor; ?>
    </span>
    <span class="rating__value"><?= format_rating($rating) ?></span>
    <span class="rating__scale">z 5</span>
</div>
