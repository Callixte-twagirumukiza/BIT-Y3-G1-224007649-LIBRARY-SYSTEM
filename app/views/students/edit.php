<section class="student-form-page" aria-labelledby="student-form-title">
    <header class="student-page-heading">
        <div>
            <a class="student-back-link" href="<?= esc($config['base_url']) ?>/students/<?= (int) $student['id'] ?>">← Student profile</a>
            <p class="student-eyebrow">Student records</p>
            <h1 id="student-form-title"><?= esc($title) ?></h1>
            <p class="student-page-description">Update the contact and enrollment details for <?= esc($student['name'] ?? 'this student') ?>.</p>
        </div>
    </header>

    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <form method="post" action="<?= esc($config['base_url']) ?>/students/<?= (int) $student['id'] ?>" class="management-form student-form-card">
        <?= csrf_field() ?>
        <?php require __DIR__ . '/form_fields.php'; ?>
        <div class="student-form-actions">
            <a class="student-secondary-action" href="<?= esc($config['base_url']) ?>/students/<?= (int) $student['id'] ?>">Cancel</a>
            <button type="submit" class="student-primary-action">Save changes</button>
        </div>
    </form>
</section>
