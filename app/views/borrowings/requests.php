<section class="borrowings-page" aria-labelledby="borrowing-requests-title">
    <header class="borrowing-page-heading">
        <div>
            <p class="borrowing-eyebrow">Student self-service</p>
            <h1 id="borrowing-requests-title"><?= esc($title) ?></h1>
            <p class="borrowing-page-description">
                Review requests before loans are activated. <?= (int) $pending_count ?> pending.
            </p>
        </div>
        <a class="borrowing-secondary-action" href="<?= esc($config['base_url']) ?>/borrowings">
            View borrowing records
        </a>
    </header>

    <?php if (!empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <nav class="borrowing-filter-list" aria-label="Filter borrowing requests">
        <?php foreach (['all' => 'All requests', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label): ?>
            <a class="<?= $filter === $key ? 'is-selected' : '' ?>"
               href="<?= esc($config['base_url']) ?>/borrowing-requests?filter=<?= esc($key) ?>"
               <?= $filter === $key ? 'aria-current="page"' : '' ?>><?= esc($label) ?></a>
        <?php endforeach; ?>
    </nav>

    <section class="borrowing-list-card" aria-label="Student borrowing requests">
        <div class="registration-table-wrapper">
            <table class="registration-table borrowing-request-table">
                <thead>
                    <tr>
                        <th scope="col">Student</th>
                        <th scope="col">Email</th>
                        <th scope="col">Requested book</th>
                        <th scope="col">Request date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Available</th>
                        <th scope="col">Due date</th>
                        <th scope="col">Decision</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($requests as $request):
                    $isPending = $request['status'] === 'pending';
                    $requestStatus = in_array($request['status'], ['borrowed', 'returned'], true)
                        ? 'Approved'
                        : ucfirst((string) $request['status']);
                    $statusClass = match ($request['status']) {
                        'pending' => 'is-pending',
                        'rejected' => 'is-rejected',
                        default => 'is-approved',
                    };
                ?>
                    <tr>
                        <td data-label="Student">
                            <?= esc($request['student_name']) ?>
                            <small><?= esc($request['student_number']) ?></small>
                        </td>
                        <td data-label="Email"><?= esc($request['student_email']) ?></td>
                        <td data-label="Requested book">
                            <?= esc($request['book_title']) ?>
                            <small>ISBN <?= esc($request['isbn']) ?></small>
                        </td>
                        <td data-label="Request date"><?= esc(substr((string) $request['requested_at'], 0, 10)) ?></td>
                        <td data-label="Status">
                            <span class="student-request-status <?= $statusClass ?>"><?= esc($requestStatus) ?></span>
                        </td>
                        <td data-label="Available"><?= (int) $request['available_copies'] ?></td>
                        <td data-label="Due date">
                            <?= $request['due_date'] !== null ? esc($request['due_date']) : '-' ?>
                        </td>
                        <td data-label="Decision" class="registration-actions">
                            <?php if ($isPending): ?>
                                <form method="post" action="<?= esc($config['base_url']) ?>/borrowing-requests/<?= (int) $request['id'] ?>/approve">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="registration-approve">Approve</button>
                                </form>
                                <form method="post" action="<?= esc($config['base_url']) ?>/borrowing-requests/<?= (int) $request['id'] ?>/reject">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="registration-reject">Reject</button>
                                </form>
                            <?php else: ?>
                                <span aria-hidden="true">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$requests): ?>
                    <tr><td class="borrowing-empty-cell" colspan="8">No borrowing requests found for this filter.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php if ($pages > 1): ?>
        <nav class="borrowing-pagination" aria-label="Borrowing request pages">
            <span>Showing <?= ($page - 1) * $per_page + 1 ?> to <?= min($page * $per_page, $total) ?> of <?= (int) $total ?> requests</span>
            <div>
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <a class="<?= $i === $page ? 'is-current' : '' ?>"
                       href="<?= esc($config['base_url']) ?>/borrowing-requests?<?= esc(http_build_query(['filter' => $filter, 'page' => $i])) ?>"
                       <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                <?php endfor; ?>
            </div>
        </nav>
    <?php endif; ?>
</section>
