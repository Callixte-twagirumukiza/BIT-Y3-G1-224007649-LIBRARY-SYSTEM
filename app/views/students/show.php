<section class="student-details-page" aria-labelledby="student-profile-title">
    <header class="student-page-heading">
        <div>
            <a class="student-back-link" href="<?= esc($config['base_url']) ?>/students">← Student directory</a>
            <p class="student-eyebrow">Student records</p>
            <h1 id="student-profile-title">Student profile</h1>
        </div>
        <a class="student-primary-action" href="<?= esc($config['base_url']) ?>/students/<?= (int) $student['id'] ?>/edit">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path></svg>
            <span>Edit student</span>
        </a>
    </header>

    <?php if (!empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <article class="student-record-card">
        <div class="student-record-header">
            <span class="student-profile-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="8" r="4"></circle></svg>
            </span>
            <div class="student-record-identity">
                <h2><?= esc($student['name']) ?></h2>
                <span>Student no. <?= esc($student['student_number']) ?></span>
            </div>
            <span class="student-status <?= (int) $student['is_active'] === 1 ? 'is-active' : 'is-inactive' ?>">
                <span aria-hidden="true"></span><?= (int) $student['is_active'] === 1 ? 'Active' : 'Inactive' ?>
            </span>
        </div>

        <dl class="student-info-grid">
            <div>
                <dt>Email address</dt>
                <dd><a href="mailto:<?= esc($student['email']) ?>"><?= esc($student['email']) ?></a></dd>
            </div>
            <div>
                <dt>Phone number</dt>
                <dd><?= !empty($student['phone']) ? esc((string) $student['phone']) : 'Not provided' ?></dd>
            </div>
            <div>
                <dt>Department</dt>
                <dd><?= esc($student['department']) ?></dd>
            </div>
            <div>
                <dt>Borrowing records</dt>
                <dd><?= (int) $borrowingCount ?></dd>
            </div>
        </dl>

        <div class="student-record-footer">
            <span>Enrollment status</span>
            <strong><?= (int) $student['is_active'] === 1 ? 'Currently active' : 'Currently inactive' ?></strong>
        </div>
    </article>

    <div class="student-detail-actions" aria-label="Student actions">
        <?php if ((int) $student['is_active'] === 1): ?>
            <form method="post" action="<?= esc($config['base_url']) ?>/students/<?= (int) $student['id'] ?>/deactivate" onsubmit="return confirm('Deactivate this student? They will no longer be able to borrow books.');">
                <?= csrf_field() ?>
                <button type="submit" class="student-deactivate-action">Deactivate student</button>
            </form>
        <?php endif; ?>
        <form method="post" action="<?= esc($config['base_url']) ?>/students/<?= (int) $student['id'] ?>/delete" onsubmit="return confirm('Permanently delete this student? Students with borrowing history cannot be deleted.');">
            <?= csrf_field() ?>
            <button type="submit" class="student-delete-action">Delete student</button>
        </form>
    </div>
</section>
