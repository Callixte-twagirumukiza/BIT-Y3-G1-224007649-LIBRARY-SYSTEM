<section class="registration-page" aria-labelledby="registration-page-title">
    <header class="registration-heading">
        <div>
            <p class="registration-eyebrow">Account approvals</p>
            <h1 id="registration-page-title"><?= esc($title) ?></h1>
            <p>Review student applications matched to active student records.</p>
        </div>
    </header>

    <?php if (!empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <section class="registration-card" aria-label="Pending student applications">
        <?php if ($registrations): ?>
            <div class="registration-table-wrapper">
                <table class="registration-table">
                    <thead>
                        <tr>
                            <th scope="col">Student</th>
                            <th scope="col">Registration number</th>
                            <th scope="col">Email</th>
                            <th scope="col">Submitted</th>
                            <th scope="col"><span class="student-visually-hidden">Decision</span></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($registrations as $registration): ?>
                        <tr>
                            <td data-label="Student"><?= esc($registration['name']) ?></td>
                            <td data-label="Registration number"><?= esc($registration['student_number']) ?></td>
                            <td data-label="Email"><?= esc($registration['email']) ?></td>
                            <td data-label="Submitted"><?= esc((string) $registration['created_at']) ?></td>
                            <td data-label="Decision" class="registration-actions">
                                <form method="post" action="<?= esc($config['base_url']) ?>/registrations/<?= (int) $registration['id'] ?>/approve">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="registration-approve">Approve</button>
                                </form>
                                <form method="post" action="<?= esc($config['base_url']) ?>/registrations/<?= (int) $registration['id'] ?>/reject">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="registration-reject">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="registration-empty">There are no pending student registrations.</p>
        <?php endif; ?>
    </section>
</section>
