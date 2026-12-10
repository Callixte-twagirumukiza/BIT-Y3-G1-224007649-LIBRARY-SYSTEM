<section class="auth-container auth-registration-page" aria-labelledby="registration-title">
    <div class="auth-card auth-registration-card">
        <?php require dirname(__DIR__) . '/layouts/institution_brand.php'; ?>
        <p class="eyebrow">Student portal</p>
        <h1 id="registration-title"><?= esc($title) ?></h1>
        <p class="auth-description">Request an account using the details in your existing student record.</p>

        <?php if ($submitted): ?>
            <div class="registration-result-message" role="status">
                If your registration number and email match an active student record and no account already exists, your application is now pending librarian approval. Otherwise, contact the librarian to verify your record.
            </div>
            <p class="auth-links"><a href="<?= esc($config['base_url']) ?>/student/login">Go to student sign in</a></p>
        <?php else: ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-error" role="alert"><?= esc((string) $error) ?></div>
            <?php endif; ?>
            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error" role="alert"><?= esc($errors['general']) ?></div>
            <?php endif; ?>

            <form class="auth-registration-form" method="post" action="<?= esc($config['base_url']) ?>/register">
                <?= csrf_field() ?>
                <div class="form-group registration-field-student-number">
                    <label for="student_number">Student registration number</label>
                    <input id="student_number" name="student_number" maxlength="30"
                           value="<?= esc((string) ($registration['student_number'] ?? '')) ?>" required>
                    <?php if (!empty($errors['student_number'])): ?><small class="field-error"><?= esc($errors['student_number']) ?></small><?php endif; ?>
                </div>
                <div class="form-group registration-field-email">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" maxlength="191" autocomplete="email"
                           value="<?= esc((string) ($registration['email'] ?? '')) ?>" required>
                    <?php if (!empty($errors['email'])): ?><small class="field-error"><?= esc($errors['email']) ?></small><?php endif; ?>
                </div>
                <div class="form-group registration-field-password">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required>
                    <?php if (!empty($errors['password'])): ?><small class="field-error"><?= esc($errors['password']) ?></small><?php endif; ?>
                </div>
                <div class="form-group registration-field-confirmation">
                    <label for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                    <?php if (!empty($errors['password_confirmation'])): ?><small class="field-error"><?= esc($errors['password_confirmation']) ?></small><?php endif; ?>
                </div>
                <button type="submit" class="button-primary registration-submit">Submit registration</button>
            </form>
            <p class="auth-links">
                <a href="<?= esc($config['base_url']) ?>/student/login">Already approved? Sign in</a>
                <a href="<?= esc($config['base_url']) ?>/login">Librarian sign in</a>
            </p>
        <?php endif; ?>
    </div>
</section>