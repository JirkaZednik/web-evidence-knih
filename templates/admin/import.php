<?php

use App\Security\Csrf;

/**
 * Import page: bundled file, file upload and the result of the last import.
 *
 * @var App\Import\ImportResult|null $result
 * @var string|null                  $error
 * @var string                       $bundledName
 * @var App\Security\Csrf            $csrf
 */
?>
<p class="eyebrow">Hromadné nahrání</p>
<h1 class="page-title">Import knih</h1>
<p class="muted">Knihy, které už v katalogu jsou (stejný název, autor a rok vydání), se přeskočí.</p>

<?php if ($error !== null): ?>
    <p class="alert alert--error" role="alert"><?= e($error) ?></p>
<?php endif; ?>

<?php if ($result !== null): ?>
    <section class="card import-result" aria-labelledby="import-result-title">
        <h2 class="import-result__title" id="import-result-title">Import dokončen</h2>

        <dl class="stats">
            <div class="stats__item stats__item--success">
                <dt>přidáno</dt>
                <dd><?= $result->added ?></dd>
            </div>
            <div class="stats__item">
                <dt>přeskočeno – už v katalogu</dt>
                <dd><?= count($result->skipped) ?></dd>
            </div>
            <div class="stats__item stats__item--error">
                <dt>neplatné záznamy</dt>
                <dd><?= count($result->invalid) ?></dd>
            </div>
        </dl>

        <?php if ($result->issues() !== []): ?>
            <div class="table-wrap">
                <table class="data-table">
                    <caption class="visually-hidden">Nenaimportované záznamy</caption>
                    <thead>
                        <tr>
                            <th scope="col">Záznam</th>
                            <th scope="col">Název</th>
                            <th scope="col">Důvod</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($result->issues() as $issue): ?>
                            <tr>
                                <td>#<?= $issue->position ?></td>
                                <th scope="row"><?= $issue->title !== '' ? e($issue->title) : '<span class="muted">bez názvu</span>' ?></th>
                                <td><?= e($issue->reason) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <a class="button button--outline" href="/">Zobrazit katalog</a>
    </section>
<?php endif; ?>

<div class="import-options">
    <form class="card import-option" method="post" action="/admin/import/pripraveny">
        <input type="hidden" name="<?= Csrf::FIELD ?>" value="<?= e($csrf->token()) ?>">
        <h2 class="import-option__title">Připravený soubor</h2>
        <p class="muted">Naimportuje knihy ze souboru <code><?= e($bundledName) ?></code>, který je součástí aplikace.</p>
        <button class="button button--primary" type="submit">Importovat <?= e($bundledName) ?></button>
    </form>

    <form class="card import-option" method="post" action="/admin/import/soubor" enctype="multipart/form-data" data-import-form>
        <input type="hidden" name="<?= Csrf::FIELD ?>" value="<?= e($csrf->token()) ?>">
        <h2 class="import-option__title">Vlastní soubor</h2>
        <label class="dropzone">
            <span class="dropzone__title">Přetáhněte soubor sem</span>
            <span class="dropzone__hint">nebo vyberte z počítače · pouze .json, max. 2 MB</span>
            <input class="dropzone__input" type="file" name="file" accept=".json,application/json" required>
        </label>
        <button class="button button--outline" type="submit">Nahrát a importovat</button>
    </form>
</div>
