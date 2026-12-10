<header class="site-header">
    <div class="header-inner">
        <?php
        $librarian = authenticated_librarian();
        $student = authenticated_student();
        if ($librarian !== null) {
            $navigation = [
                '/dashboard' => 'Dashboard',
                '/students' => 'Students',
                '/books' => 'Books',
                '/borrowings' => 'Borrowings',
                '/borrowing-requests' => 'Borrowing Requests',
                '/registrations' => 'Registrations',
                '/reports' => 'Reports',
            ];
            $logoutPath = '/logout';
        } elseif ($student !== null) {
            $navigation = [
                '/student/dashboard' => 'Dashboard',
                '/student/books' => 'Available books',
                '/student/borrowings' => 'Borrowing history',
            ];
            $logoutPath = '/student/logout';
        } else {
            $navigation = [];
            $logoutPath = '';
        }
        $brandPath = $student !== null ? '/student/dashboard' : '/';
        $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $basePath = parse_url($config['base_url'], PHP_URL_PATH) ?: '';
        if ($basePath !== '' && $basePath !== '/' && str_starts_with($currentPath, $basePath)) {
            $currentPath = substr($currentPath, strlen($basePath));
        }
        $currentPath = '/' . trim($currentPath, '/');
        if ($currentPath === '/') {
            $currentPath = '/dashboard';
        }
        ?>
        <a class="brand" href="<?= esc($config['base_url']) ?><?= $brandPath ?>">
            <?php require __DIR__ . '/institution_brand.php'; ?>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" aria-label="Toggle navigation">Menu</button>
        <nav class="main-nav" id="main-navigation" aria-label="Main navigation">
            <?php if ($navigation): ?>
                <?php foreach ($navigation as $routePath => $label):
                    $isActive = $currentPath === $routePath || str_starts_with($currentPath, $routePath . '/');
                ?>
                    <a class="nav-link<?= $isActive ? ' active' : '' ?>"
                       href="<?= esc($config['base_url']) ?><?= $routePath ?>"
                       <?= $isActive ? 'aria-current="page"' : '' ?>><?= esc($label) ?></a>
                <?php endforeach; ?>
                <form method="post" action="<?= esc($config['base_url']) ?><?= $logoutPath ?>" class="logout-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="button-link">Logout</button>
                </form>
            <?php endif; ?>
        </nav>
        <?php if ($librarian !== null): ?>
            <?php $profileClass = 'header-profile'; ?>
            <?php require __DIR__ . '/librarian_profile.php'; ?>
        <?php elseif ($student !== null): ?>
            <?php require __DIR__ . '/student_profile.php'; ?>
        <?php endif; ?>
    </div>
</header>