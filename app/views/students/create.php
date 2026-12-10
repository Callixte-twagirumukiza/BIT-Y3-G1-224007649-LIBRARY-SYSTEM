<section class="student-form-page" aria-labelledby="student-form-title">
    <header class="student-page-heading">
        <div>
            <a class="student-back-link" href="<?= esc($config['base_url']) ?>/students">← Student directory</a>
            <p class="student-eyebrow">Student records</p>
            <h1 id="student-form-title"><?= esc($title) ?></h1>
            <p class="student-page-description">Add a student to the library directory.</p>
        </div>
    </header>

    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <form method="post" action="<?= esc($config['base_url']) ?>/students" class="management-form student-form-card">
        <?= csrf_field() ?>
        <?php require __DIR__ . '/form_fields.php'; ?>
        <div class="student-form-actions">
            <a class="student-secondary-action" href="<?= esc($config['base_url']) ?>/students">Cancel</a>
            <button type="submit" class="student-primary-action">Create student</button>
        </div>
    </form>
</section>
