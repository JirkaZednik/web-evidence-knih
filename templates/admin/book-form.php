<?php

use App\Security\Csrf;
use App\Validation\BookValidator;

/**
 * Form for adding a book. Errors come from the server-side BookValidator.
 *
 * @var array<string, string> $values
 * @var array<string, string> $errors      Field name (or "form") => message
 * @var string|null           $success
 * @var string|null           $successLink
 * @var int                   $maxYear
 * @var App\Security\Csrf     $csrf
 */
$fieldLabels = ['title' => 'Název knihy', 'author' => 'Autor', 'year' => 'Rok vydání', 'rating' => 'Hodnocení', 'annotation' => 'Anotace'];

// Accessibility attributes linking an invalid field to its error message
$errorAttributes = static fn (string $field): string => isset($errors[$field])
    ? " aria-invalid=\"true\" aria-describedby=\"{$field}-error\""
    : '';
?>
<p class="eyebrow">Katalog · nová položka</p>
<h1 class="page-title">Přidat knihu</h1>
<p class="muted">Pole označená hvězdičkou jsou povinná.</p>

<?php if ($success !== null): ?>
    <div class="alert alert--success" role="status">
        <?= e($success) ?>
        <?php if ($successLink !== null): ?>
            <a href="<?= e($successLink) ?>">Zobrazit v katalogu</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<form class="card book-form" method="post" action="/admin/kniha/nova" data-book-form>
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

    <fieldset class="field rating-input" id="rating"<?= $errorAttributes('rating') ?>>
        <legend class="field__label">Hodnocení</legend>
        <div class="rating-input__options">
            <?php for ($stars = 1; $stars <= BookValidator::MAX_RATING; $stars++): ?>
                <label class="rating-input__option">
                    <input type="radio" name="rating" value="<?= $stars ?>"<?= $values['rating'] === (string) $stars ? ' checked' : '' ?>>
                    <span><?= $stars ?> z 5</span>
                </label>
            <?php endfor; ?>
            <label class="rating-input__option rating-input__option--none">
                <input type="radio" name="rating" value=""<?= $values['rating'] === '' ? ' checked' : '' ?>>
                <span>Bez hodnocení</span>
            </label>
        </div>
        <?php if (isset($errors['rating'])): ?><p class="field__error" id="rating-error"><?= e($errors['rating']) ?></p><?php endif; ?>
    </fieldset>

    <div class="field">
        <label class="field__label" for="annotation">Anotace</label>
        <textarea class="field__input" id="annotation" name="annotation" rows="5"
                  maxlength="<?= BookValidator::MAX_ANNOTATION_LENGTH ?>"<?= $errorAttributes('annotation') ?>><?= e($values['annotation']) ?></textarea>
        <?php if (isset($errors['annotation'])): ?><p class="field__error" id="annotation-error"><?= e($errors['annotation']) ?></p><?php endif; ?>
    </div>

    <div class="form-actions">
        <button class="button button--primary" type="submit">Uložit knihu</button>
    </div>
</form>
