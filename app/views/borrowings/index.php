<section class="borrowings-page" aria-labelledby="borrowings-title">
    <header class="borrowing-page-heading">
        <div>
            <p class="borrowing-eyebrow">Circulation &amp; accounts</p>
            <h1 id="borrowings-title"><?= esc($title) ?></h1>
            <p class="borrowing-page-description">Review loan activity, due dates, returns, and fine balances.</p>
        </div>
        <a class="borrowing-primary-action" href="<?= esc($config['base_url']) ?>/borrowings/create">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
            <span>New borrowing</span>
        </a>
    </header>

    <?php if (!empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <nav class="borrowing-filter-list" aria-label="Filter borrowing records">
        <?php foreach (['all' => 'All records', 'current' => 'Borrowed', 'returned' => 'Returned', 'overdue' => 'Overdue'] as $key => $label): ?>
            <a class="<?= $filter === $key ? 'is-selected' : '' ?>"
               href="<?= esc($config['base_url']) ?>/borrowings?<?= esc(http_build_query(['filter' => $key, 'search' => $search])) ?>"
               <?= $filter === $key ? 'aria-current="page"' : '' ?>><?= esc($label) ?></a>
        <?php endforeach; ?>
    </nav>

    <section class="borrowing-list-card" aria-labelledby="borrowing-list-title">
        <div class="borrowing-list-heading">
            <div>
                <h2 id="borrowing-list-title">Borrowing records</h2>
                <p>Search by student, student number, book title, or ISBN.</p>
            </div>
            <form method="get" action="<?= esc($config['base_url']) ?>/borrowings" class="borrowing-search-form">
                <input type="hidden" name="filter" value="<?= esc($filter) ?>">
                <label class="borrowing-visually-hidden" for="borrowing-search">Search borrowing records</label>
                <div class="borrowing-search-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                    <input id="borrowing-search" name="search" type="search" value="<?= esc($search) ?>" placeholder="Search borrowings...">
                </div>
                <button type="submit">Search</button>
                <?php if ($search !== ''): ?>
                    <a class="borrowing-clear-search" href="<?= esc($config['base_url']) ?>/borrowings?<?= esc(http_build_query(['filter' => $filter])) ?>">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-wrapper borrowing-table-wrapper">
            <table class="borrowing-table">
                <thead>
                    <tr>
                        <th scope="col">Student</th>
                        <th scope="col">Book</th>
                        <th scope="col">Borrowed</th>
                        <th scope="col">Due date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Outstanding</th>
                        <th scope="col">Fine state</th>
                        <th scope="col"><span class="borrowing-visually-hidden">Record details</span></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($borrowings as $row):
                    $isOverdue = $row['status'] === 'borrowed' && $row['overdue_days'] > 0;
                    $statusClass = $row['status'] === 'returned' ? 'is-returned' : ($isOverdue ? 'is-overdue' : 'is-borrowed');
                    $statusLabel = $row['status'] === 'returned' ? 'Returned' : ($isOverdue ? 'Overdue' : 'Borrowed');
                    $fineStateClass = match ($row['fine_details']['state']) {
                        'Unpaid' => 'is-unpaid',
                        'Partially paid' => 'is-partial',
                        'Fully paid' => 'is-paid',
                        default => 'is-clear',
                    };
                ?>
                    <tr>
                        <td data-label="Student">
                            <span class="borrowing-person">
                                <strong><?= esc($row['student_name']) ?></strong>
                                <small><?= esc($row['student_number']) ?></small>
                            </span>
                        </td>
                        <td data-label="Book">
                            <span class="borrowing-book">
                                <strong><?= esc($row['book_title']) ?></strong>
                                <small>ISBN <?= esc($row['isbn']) ?></small>
                            </span>
                        </td>
                        <td data-label="Borrowed"><time><?= esc(substr((string) $row['borrowed_at'], 0, 10)) ?></time></td>
                        <td data-label="Due date">
                            <time class="<?= $isOverdue ? 'is-past-due' : '' ?>"><?= esc($row['due_date']) ?></time>
                            <?php if ($isOverdue): ?><small class="borrowing-overdue-note"><?= (int) $row['overdue_days'] ?> <?= $row['overdue_days'] === 1 ? 'day' : 'days' ?> overdue</small><?php endif; ?>
                        </td>
                        <td data-label="Status"><span class="borrowing-status <?= $statusClass ?>"><span aria-hidden="true"></span><?= esc($statusLabel) ?></span></td>
                        <td data-label="Outstanding">
                            <strong class="borrowing-balance <?= $row['fine_details']['outstanding'] > 0 ? 'has-balance' : '' ?>">
                                <?= number_format($row['fine_details']['outstanding'], 2) ?> <small>RWF</small>
                            </strong>
                        </td>
                        <td data-label="Fine state"><span class="borrowing-fine-state <?= $fineStateClass ?>"><?= esc($row['fine_details']['state']) ?></span></td>
                        <td data-label="Details" class="borrowing-table-action">
                            <a href="<?= esc($config['base_url']) ?>/borrowings/<?= (int) $row['id'] ?>">View record</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$borrowings): ?>
                    <tr><td class="borrowing-empty-cell" colspan="8"><?= $search !== '' ? 'No borrowing records match your search.' : 'No borrowing records found for this filter.' ?></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php if ($pages > 1): ?>
        <?php $firstPage = max(1, $page - 2); $lastPage = min($pages, $page + 2); ?>
        <nav class="borrowing-pagination" aria-label="Borrowing record pages">
            <span>Showing <?= $total > 0 ? (($page - 1) * $per_page + 1) : 0 ?> to <?= min($page * $per_page, $total) ?> of <?= (int) $total ?> records</span>
            <div>
                <?php if ($page > 1): ?>
                    <a href="<?= esc($config['base_url']) ?>/borrowings?<?= esc(http_build_query(['filter' => $filter, 'search' => $search, 'page' => $page - 1])) ?>" aria-label="Previous page">Previous</a>
                <?php endif; ?>
                <?php if ($firstPage > 1): ?>
                    <a href="<?= esc($config['base_url']) ?>/borrowings?<?= esc(http_build_query(['filter' => $filter, 'search' => $search, 'page' => 1])) ?>">1</a>
                    <?php if ($firstPage > 2): ?><span class="borrowing-pagination-ellipsis" aria-hidden="true">...</span><?php endif; ?>
                <?php endif; ?>
                <?php for ($i = $firstPage; $i <= $lastPage; $i++): ?>
                    <a class="<?= $i === $page ? 'is-current' : '' ?>"
                       href="<?= esc($config['base_url']) ?>/borrowings?<?= esc(http_build_query(['filter' => $filter, 'search' => $search, 'page' => $i])) ?>"
                       <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($lastPage < $pages): ?>
                    <?php if ($lastPage < $pages - 1): ?><span class="borrowing-pagination-ellipsis" aria-hidden="true">...</span><?php endif; ?>
                    <a href="<?= esc($config['base_url']) ?>/borrowings?<?= esc(http_build_query(['filter' => $filter, 'search' => $search, 'page' => $pages])) ?>"><?= (int) $pages ?></a>
                <?php endif; ?>
                <?php if ($page < $pages): ?>
                    <a href="<?= esc($config['base_url']) ?>/borrowings?<?= esc(http_build_query(['filter' => $filter, 'search' => $search, 'page' => $page + 1])) ?>" aria-label="Next page">Next</a>
                <?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>
</section>
