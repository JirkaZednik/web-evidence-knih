<?php

use App\Security\Csrf;
use App\Validation\BookValidator;
use App\View\Cover;

/**
 * Form for adding a new book, or editing an existing one when $book is set.
 * Errors come from the server-side BookValidator.
 *
 * @var App\Model\Book|null   $book        The edited book
 * @var array<string, string> $values
 * @var array<string, string> $errors      Field name (or "form") => message
 * @var string|null           $success
 * @var string|null           $successLink
 * @var int                   $maxYear
 * @var App\Security\Csrf     $csrf
 */
$previewColors = Cover::colors($values['title']);
$isEdit = $book !== null;

// A decimal rating from the import (e.g. 4.6) has no star of its own, so it gets an extra option
$wholeRatings = array_map('strval', range(1, BookValidator::MAX_RATING));
$keptRating = $values['rating'] !== '' && !in_array($values['rating'], $wholeRatings, true) ? $values['rating'] : null;
$fieldLabels = ['title' => 'Název knihy', 'author' => 'Autor', 'year' => 'Rok vydání', 'rating' => 'Hodnocení', 'annotation' => 'Anotace'];

// Accessibility attributes linking an invalid field to its error message
$errorAttributes = static fn (string $field): string => isset($errors[$field])
    ? " aria-invalid=\"true\" aria-describedby=\"{$field}-error\""
    : '';
?>
<p class="eyebrow"><?= $isEdit ? 'Katalog · úprava' : 'Katalog · nová položka' ?></p>
<h1 class="page-title"><?= $isEdit ? 'Upravit knihu' : 'Přidat knihu' ?></h1>
<p class="muted">Pole označená hvězdičkou jsou povinná.</p>

<?php if ($success !== null): ?>
    <div class="alert alert--success" role="status">
        <?= e($success) ?>
        <?php if ($successLink !== null): ?>
            <a href="<?= e($successLink) ?>">Zobrazit v katalogu</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="book-form-layout">
<form class="card book-form" method="post" action="<?= $isEdit ? "/admin/kniha/{$book->id}/upravit" : '/admin/kniha/nova' ?>" data-book-form>
    <?php if ($errors !== []): ?>
        <div class="alert alert--error" role="alert">
            <?php if (isset($errors['form'])): ?>
                <p><?= e($errors['form']) ?></p>
            <?php else: ?>
                <p>Formulář obsahuje chyby. Opravte prosím zvýrazněná pole:</p>
                <ul>
                    <?php foreach ($errors as $field => $message): ?>
                        <li><a href="#<?= $field ?>"><?= $fieldLabels[$field] ?></a>: <?= e($message) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <input type="hidden" name="<?= Csrf::FIELD ?>" value="<?= e($csrf->token()) ?>">

    <div class="field">
        <label class="field__label" for="title">Název knihy <span class="required" aria-hidden="true">*</span></label>
        <input class="field__input" id="title" name="title" type="text" value="<?= e($values['title']) ?>"
               required maxlength="<?= BookValidator::MAX_TEXT_LENGTH ?>"<?= $errorAttributes('title') ?>>
        <?php if (isset($errors['title'])): ?><p class="field__error" id="title-error"><?= e($errors['title']) ?></p><?php endif; ?>
    </div>

    <div class="form-row">
        <div class="field">
            <label class="field__label" for="author">Autor <span class="required" aria-hidden="true">*</span></label>
            <input class="field__input" id="author" name="author" type="text" value="<?= e($values['author']) ?>"
                   required maxlength="<?= BookValidator::MAX_TEXT_LENGTH ?>"<?= $errorAttributes('author') ?>>
            <?php if (isset($errors['author'])): ?><p class="field__error" id="author-error"><?= e($errors['author']) ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label class="field__label" for="year">Rok vydání <span class="required" aria-hidden="true">*</span></label>
            <input class="field__input" id="year" name="year" type="number" inputmode="numeric" value="<?= e($values['year']) ?>"
                   required min="<?= BookValidator::MIN_YEAR ?>" max="<?= $maxYear ?>" step="1"<?= $errorAttributes('year') ?>>
            <?php if (isset($errors['year'])): ?><p class="field__error" id="year-error"><?= e($errors['year']) ?></p><?php endif; ?>
        </div>
    </div>

    <fieldset class="field rating-input" id="rating">
        <legend class="field__label">Hodnocení</legend>
        <div class="rating-input__options">
            <?php for ($stars = 1; $stars <= BookValidator::MAX_RATING; $stars++): ?>
                <label class="rating-input__option">
                    <input class="visually-hidden" type="radio" name="rating" value="<?= $stars ?>"<?= $values['rating'] === (string) $stars ? ' checked' : '' ?><?= $errorAttributes('rating') ?>>
                    <svg class="rating-input__star" width="30" height="30" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>
                    <span class="visually-hidden"><?= $stars ?> z 5</span>
                </label>
            <?php endfor; ?>
            <?php if ($keptRating !== null): ?>
                <label class="rating-input__option rating-input__option--none">
                    <input class="visually-hidden" type="radio" name="rating" value="<?= e($keptRating) ?>" checked<?= $errorAttributes('rating') ?>>
                    <span>Ponechat <?= e(str_replace('.', ',', $keptRating)) ?></span>
                </label>
            <?php endif; ?>
            <label class="rating-input__option rating-input__option--none">
                <input class="visually-hidden" type="radio" name="rating" value=""<?= $values['rating'] === '' ? ' checked' : '' ?><?= $errorAttributes('rating') ?>>
                <span>Bez hodnocení</span>
            </label>
        </div>
        <?php if (isset($errors['rating'])): ?><p class="field__error" id="rating-error"><?= e($errors['rating']) ?></p><?php endif; ?>
    </fieldset>

    <div class="field">
        <label class="field__label" for="annotation">Anotace</label>
        <textarea class="field__input" id="annotation" name="annotation" rows="5"
                  maxlength="<?= BookValidator::MAX_ANNOTATION_LENGTH ?>"<?= $errorAttributes('annotation') ?>><?= e($values['annotation']) ?></textarea>
        <span class="field__hint" data-annotation-counter><?= mb_strlen($values['annotation']) ?> / <?= BookValidator::MAX_ANNOTATION_LENGTH ?> znaků</span>
        <?php if (isset($errors['annotation'])): ?><p class="field__error" id="annotation-error"><?= e($errors['annotation']) ?></p><?php endif; ?>
    </div>

    <div class="form-actions">
        <?php if ($isEdit): ?>
            <a class="button button--outline" href="/admin/knihy">Zrušit</a>
        <?php endif; ?>
        <button class="button button--primary" type="submit"><?= $isEdit ? 'Uložit změny' : 'Uložit knihu' ?></button>
    </div>
</form>

<!-- Live preview of the catalog card, updated by admin-form.js -->
<aside class="book-preview" data-book-preview aria-hidden="true">
    <p class="book-preview__label">Náhled v katalogu</p>
    <div class="cover" style="--cover-bg: <?= $previewColors['background'] ?>; --cover-text: <?= $previewColors['text'] ?>">
        <span class="cover__author" data-preview-author data-placeholder="Autor"><?= e($values['author']) ?: 'Autor' ?></span>
        <span class="cover__title" data-preview-title data-placeholder="Název knihy"><?= e($values['title']) ?: 'Název knihy' ?></span>
    </div>
    <p class="book-preview__note">Barva obálky se v katalogu určí podle názvu knihy.</p>
</aside>
</div>

<script type="module" src="<?= asset('/assets/js/admin-form.js') ?>"></script>
