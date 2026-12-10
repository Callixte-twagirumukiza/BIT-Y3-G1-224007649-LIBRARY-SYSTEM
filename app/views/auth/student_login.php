<section class="auth-container" aria-labelledby="student-login-title">
    <div class="auth-card">
        <?php require dirname(__DIR__) . '/layouts/institution_brand.php'; ?>
        <p class="eyebrow">Student portal</p>
        <h1 id="student-login-title"><?= esc($title) ?></h1>
        <p class="auth-description">Sign in after a librarian approves your registration.</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error" role="alert"><?= esc((string) $error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= esc($config['base_url']) ?>/student/login">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" autocomplete="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <button type="submit" class="button-primary">Sign in</button>
        </form>

        <p class="auth-links">
            <a href="<?= esc($config['base_url']) ?>/register">Request a student account</a>
            <a href="<?= esc($config['base_url']) ?>/login">Librarian sign in</a>
        </p>
    </div>
</section>
