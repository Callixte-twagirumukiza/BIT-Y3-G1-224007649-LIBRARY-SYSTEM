<?php

$icons = [
    'dashboard' => '<rect x="3" y="3" width="8" height="8" rx="1.5"></rect><rect x="13" y="3" width="8" height="5" rx="1.5"></rect><rect x="13" y="10" width="8" height="11" rx="1.5"></rect><rect x="3" y="13" width="8" height="8" rx="1.5"></rect>',
    'students' => '<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="10" cy="7" r="4"></circle><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>',
    'books' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"></path><path d="M8 7h8M8 11h8"></path>',
    'borrowings' => '<path d="M8 7h12M16 3l4 4-4 4M16 17H4m4-4-4 4 4 4"></path>',
    'reports' => '<path d="M4 19V5m0 14h17"></path><path d="m7 15 4-4 3 2 6-7"></path>',
    'person' => '<path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="8" r="4"></circle>',
    'registrations' => '<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="10" cy="7" r="4"></circle><path d="m17 11 2 2 4-4"></path>',
    'add' => '<path d="M12 5v14M5 12h14"></path>',
    'return' => '<path d="M9 14 4 9l5-5"></path><path d="M20 20v-7a4 4 0 0 0-4-4H4"></path>',
    'report' => '<path d="M8 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3"></path><path d="M18 2h4v4M10 14 22 2"></path>',
    'students_stat' => '<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="10" cy="7" r="4"></circle>',
    'books_stat' => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v18H6.5A2.5 2.5 0 0 1 4 18.5z"></path><path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H20M8 7h7"></path>',
    'copies' => '<rect x="8" y="8" width="13" height="13" rx="2"></rect><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"></path>',
    'active' => '<path d="M8 7h12M16 3l4 4-4 4M16 17H4m4-4-4 4 4 4"></path>',
    'returned' => '<path d="m5 12 4 4L19 6"></path><circle cx="12" cy="12" r="9"></circle>',
    'overdue' => '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path>',
    'fines' => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M7 9h.01M17 15h.01M12 9v6"></path>',
    'paid' => '<path d="m5 12 4 4L19 6"></path><circle cx="12" cy="12" r="9"></circle>',
    'outstanding' => '<circle cx="12" cy="12" r="9"></circle><path d="M12 8v8M15 10a3 3 0 0 0-3-2H9m0 4h6a2 2 0 0 1 0 4H9"></path>',
];

$navigation = [
    ['label' => 'Dashboard', 'path' => '/dashboard', 'icon' => 'dashboard'],
    ['label' => 'Students', 'path' => '/students', 'icon' => 'students'],
    ['label' => 'Books', 'path' => '/books', 'icon' => 'books'],
    ['label' => 'Borrowings', 'path' => '/borrowings', 'icon' => 'borrowings'],
    ['label' => 'Borrowing Requests', 'path' => '/borrowing-requests', 'icon' => 'borrowings'],
    ['label' => 'Reports', 'path' => '/reports', 'icon' => 'reports'],
    ['label' => 'Registrations', 'path' => '/registrations', 'icon' => 'registrations'],
];

$cards = [
    ['key' => 'active_students', 'label' => 'Active Students', 'icon' => 'students_stat', 'note' => 'Enrolled learners'],
    ['key' => 'active_books', 'label' => 'Active Books', 'icon' => 'books_stat', 'note' => 'Titles in the catalog'],
    ['key' => 'available_copies', 'label' => 'Available Copies', 'icon' => 'copies', 'note' => 'Ready to borrow'],
    ['key' => 'currently_borrowed', 'label' => 'Active Borrowings', 'icon' => 'active', 'note' => 'Currently on loan'],
    ['key' => 'returned_books', 'label' => 'Returned Books', 'icon' => 'returned', 'note' => 'Completed loans'],
    ['key' => 'overdue_books', 'label' => 'Overdue Books', 'icon' => 'overdue', 'note' => 'Past their due date'],
    ['key' => 'assessed_fines', 'label' => 'Assessed Fines', 'icon' => 'fines', 'note' => 'Total fines recorded'],
    ['key' => 'paid_fines', 'label' => 'Paid Fines', 'icon' => 'paid', 'note' => 'Payments received'],
    ['key' => 'outstanding_fines', 'label' => 'Outstanding Fines', 'icon' => 'outstanding', 'note' => 'Remaining balance'],
];

$quickActions = [
    ['label' => 'Register a student', 'description' => 'Add a learner to the directory', 'path' => '/students/create', 'icon' => 'students'],
    ['label' => 'Add a book', 'description' => 'Expand the library catalog', 'path' => '/books/create', 'icon' => 'books'],
    ['label' => 'New borrowing', 'description' => 'Record a book loan', 'path' => '/borrowings/create', 'icon' => 'add'],
    ['label' => 'Review borrowing requests', 'description' => 'Approve or reject student requests', 'path' => '/borrowing-requests', 'icon' => 'borrowings'],
    ['label' => 'Process a return', 'description' => 'Review active borrowings', 'path' => '/borrowings?filter=current', 'icon' => 'return'],
    ['label' => 'Open reports', 'description' => 'Review library activity', 'path' => '/reports', 'icon' => 'report'],
];
?>
<section class="dashboard-page" aria-labelledby="dashboard-title">
    <div class="dashboard-shell">
        <aside class="dashboard-sidebar" id="dashboard-sidebar" aria-label="Dashboard navigation">
            <a class="dashboard-brand" href="<?= esc($config['base_url']) ?>/dashboard">
                <?php require dirname(__DIR__) . '/layouts/institution_brand.php'; ?>
            </a>

            <p class="dashboard-nav-label">Workspace</p>
            <nav class="dashboard-nav" aria-label="Primary navigation">
                <?php foreach ($navigation as $item): ?>
                    <a class="dashboard-nav-link<?= $item['path'] === '/dashboard' ? ' is-active' : '' ?>"
                       href="<?= esc($config['base_url'] . $item['path']) ?>"
                       <?= $item['path'] === '/dashboard' ? 'aria-current="page"' : '' ?>>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icons[$item['icon']] ?></svg>
                        <span><?= esc($item['label']) ?></span>
                        <?php if ($item['path'] === '/registrations' && (int) ($pendingRegistrationCount ?? 0) > 0): ?>
                            <span class="dashboard-nav-count"><?= (int) $pendingRegistrationCount ?></span>
                        <?php endif; ?>
                        <?php if ($item['path'] === '/borrowing-requests' && (int) ($pendingBorrowingRequestCount ?? 0) > 0): ?>
                            <span class="dashboard-nav-count"><?= (int) $pendingBorrowingRequestCount ?></span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="dashboard-sidebar-footer">
                <span class="dashboard-sidebar-status" aria-hidden="true"></span>
                <span class="dashboard-sidebar-caption">Library system</span>
                <form method="post" action="<?= esc($config['base_url']) ?>/logout" class="dashboard-logout">
                    <?= csrf_field() ?>
                    <button type="submit">Sign out</button>
                </form>
            </div>
        </aside>

        <button class="dashboard-sidebar-backdrop" type="button" aria-label="Close navigation" hidden></button>

        <div class="dashboard-main">
            <header class="dashboard-topbar">
                <button class="dashboard-menu-toggle" type="button" aria-expanded="false" aria-controls="dashboard-sidebar" aria-label="Open navigation">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div class="dashboard-greeting">
                    <span>Welcome back</span>
                    <strong><?= esc((string) ($librarian['name'] ?? 'Librarian')) ?></strong>
                </div>
                <?php $profileClass = 'dashboard-account'; ?>
                <?php require dirname(__DIR__) . '/layouts/librarian_profile.php'; ?>
            </header>

            <div class="dashboard-content">
                <section class="dashboard-welcome" aria-labelledby="dashboard-title">
                    <div>
                        <p class="dashboard-eyebrow">Library overview · <?= esc(date('l, F j, Y')) ?></p>
                        <h1 id="dashboard-title">Dashboard</h1>
                        <p class="dashboard-welcome-copy">A clear view of your library, lending activity, and fines.</p>
                    </div>
                    <a class="dashboard-report-link" href="<?= esc($config['base_url']) ?>/reports">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icons['reports'] ?></svg>
                        <span>View reports</span>
                    </a>
                </section>

                <section class="dashboard-statistics" aria-labelledby="statistics-title">
                    <div class="dashboard-section-heading">
                        <div>
                            <h2 id="statistics-title">Library statistics</h2>
                            <p>Current totals from your library records</p>
                        </div>
                    </div>
                    <p id="dashboard-loading" class="dashboard-loading" role="status">Loading latest dashboard statistics...</p>
                    <p id="dashboard-error" class="alert alert-error" role="alert" hidden></p>
                    <div class="dashboard-stat-grid" id="dashboard-statistics">
                        <?php foreach ($cards as $card):
                            $key = $card['key'];
                            $value = $statistics[$key];
                            $display = str_contains($key, 'fines')
                                ? number_format((float) $value, 2) . ' RWF'
                                : (string) (int) $value;
                        ?>
                            <article class="dashboard-stat-card dashboard-stat-card--<?= esc($card['icon']) ?>">
                                <span class="dashboard-stat-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $icons[$card['icon']] ?></svg>
                                </span>
                                <span class="dashboard-stat-label"><?= esc($card['label']) ?></span>
                                <strong data-stat="<?= esc($key) ?>"><?= esc($display) ?></strong>
                                <small><?= esc($card['note']) ?></small>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <div class="dashboard-bottom-grid">
                    <section class="dashboard-panel dashboard-activity" aria-labelledby="activity-title">
                        <div class="dashboard-panel-heading">
                            <div>
                                <h2 id="activity-title">Recent activity</h2>
                                <p>Latest borrowing and return records</p>
                            </div>
                            <a href="<?= esc($config['base_url']) ?>/borrowings">All borrowings</a>
                        </div>

                        <?php if ($recent_activity): ?>
                            <div class="dashboard-activity-list">
                                <?php foreach ($recent_activity as $activity):
                                    $isOverdue = $activity['status'] === 'borrowed' &&
                                        $activity['due_date'] < date('Y-m-d');
                                    $activityStatus = $isOverdue
                                        ? 'Overdue'
                                        : ($activity['status'] === 'returned' ? 'Returned' : 'Borrowed');
                                    $activityDate = $activity['status'] === 'returned' && $activity['returned_at']
                                        ? $activity['returned_at']
                                        : $activity['borrowed_at'];
                                    $activityTimestamp = str_replace(' ', 'T', (string) $activityDate);
                                ?>
                                    <article class="dashboard-activity-row">
                                        <span class="dashboard-activity-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $icons['books'] ?></svg>
                                        </span>
                                        <div class="dashboard-activity-copy">
                                            <a href="<?= esc($config['base_url']) ?>/borrowings/<?= (int) $activity['id'] ?>"><?= esc($activity['book_title']) ?></a>
                                            <span><?= esc($activity['student_name']) ?> · <?= esc($activity['student_number']) ?></span>
                                        </div>
                                        <div class="dashboard-activity-meta">
                                            <span class="dashboard-activity-status dashboard-activity-status--<?= $isOverdue ? 'overdue' : esc((string) $activity['status']) ?>"><?= esc($activityStatus) ?></span>
                                            <time datetime="<?= esc($activityTimestamp) ?>"><?= esc(substr((string) $activityDate, 0, 10)) ?></time>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="dashboard-empty-state">No borrowing activity yet. New loans and returns will appear here.</p>
                        <?php endif; ?>
                    </section>

                    <section class="dashboard-panel dashboard-quick-actions" aria-labelledby="quick-actions-title">
                        <div class="dashboard-panel-heading">
                            <div>
                                <h2 id="quick-actions-title">Quick actions</h2>
                                <p>Common library tasks</p>
                            </div>
                        </div>
                        <div class="dashboard-action-list">
                            <?php foreach ($quickActions as $action): ?>
                                <a class="dashboard-action-link" href="<?= esc($config['base_url'] . $action['path']) ?>">
                                    <span class="dashboard-action-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $icons[$action['icon']] ?></svg>
                                    </span>
                                    <span class="dashboard-action-copy">
                                        <strong><?= esc($action['label']) ?></strong>
                                        <small><?= esc($action['description']) ?></small>
                                    </span>
                                    <span class="dashboard-action-arrow" aria-hidden="true">→</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</section>
