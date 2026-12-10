<section class="book-form-page" aria-labelledby="book-form-title">
    <header class="book-page-heading">
        <div>
            <a class="book-back-link" href="<?= esc($config['base_url']) ?>/books">← Book catalogue</a>
            <p class="book-eyebrow">Catalogue records</p>
            <h1 id="book-form-title"><?= esc($title) ?></h1>
            <p class="book-page-description">Add a title and its current inventory to the catalogue.</p>
        </div>
    </header>

    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <form method="post" action="<?= esc($config['base_url']) ?>/books" class="management-form book-form-card">
        <?= csrf_field() ?>
        <?php require __DIR__ . '/form_fields.php'; ?>
        <div class="book-form-actions">
            <a class="book-secondary-action" href="<?= esc($config['base_url']) ?>/books">Cancel</a>
            <button type="submit" class="book-primary-action">Create book</button>
        </div>
    </form>
</section>
