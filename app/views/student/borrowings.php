<section class="student-portal-page" aria-labelledby="student-borrowings-title">
    <header class="student-portal-welcome">
        <p class="student-portal-eyebrow">My account</p>
        <h1 id="student-borrowings-title"><?= esc($title) ?></h1>
        <p>Your current loans, returns, due dates, and fine balances.</p>
    </header>

    <section class="student-account-card" aria-labelledby="student-borrowing-history-title">
        <h2 id="student-borrowing-history-title">Borrowing history</h2>
        <?php if ($borrowings): ?>
            <div class="registration-table-wrapper">
                <table class="registration-table student-history-table">
                    <thead>
                        <tr>
                            <th scope="col">Book</th>
                            <th scope="col">Borrowed</th>
                            <th scope="col">Due date</th>
                            <th scope="col">Returned</th>
                            <th scope="col">Status</th>
                            <th scope="col">Outstanding fine</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($borrowings as $borrowing):
                        $outstanding = $borrowing['fine_details']['outstanding'];
                    ?>
                        <tr>
                            <td data-label="Book">
                                <?= esc($borrowing['book_title']) ?>
                                <small class="student-history-isbn">ISBN <?= esc($borrowing['isbn']) ?></small>
                            </td>
                            <td data-label="Borrowed"><?= esc(substr((string) $borrowing['borrowed_at'], 0, 10)) ?></td>
                            <td data-label="Due date"><?= esc($borrowing['due_date']) ?></td>
                            <td data-label="Returned">
                                <?= $borrowing['returned_at'] !== null
                                    ? esc(substr((string) $borrowing['returned_at'], 0, 10))
                                    : '-' ?>
                            </td>
                            <td data-label="Status"><?= esc(ucfirst((string) $borrowing['status'])) ?></td>
                            <td data-label="Outstanding fine"><?= number_format($outstanding, 2) ?> RWF</td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="registration-empty">You do not have any borrowing records yet.</p>
        <?php endif; ?>
    </section>

    <section class="student-account-card" aria-labelledby="student-request-status-title">
        <h2 id="student-request-status-title">Borrowing request status</h2>
        <?php if ($requests): ?>
            <div class="registration-table-wrapper">
                <table class="registration-table student-history-table">
                    <thead>
                        <tr>
                            <th scope="col">Book</th>
                            <th scope="col">Requested</th>
                            <th scope="col">Status</th>
                            <th scope="col">Due date</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($requests as $request):
                        $requestStatus = ucfirst((string) $request['request_status']);
                        $requestClass = 'is-' . esc((string) $request['request_status']);
                    ?>
                        <tr>
                            <td data-label="Book">
                                <?= esc($request['book_title']) ?>
                                <small class="student-history-isbn">ISBN <?= esc($request['isbn']) ?></small>
                            </td>
                            <td data-label="Requested"><?= esc(substr((string) $request['requested_at'], 0, 10)) ?></td>
                            <td data-label="Status">
                                <span class="student-request-status <?= $requestClass ?>"><?= esc($requestStatus) ?></span>
                            </td>
                            <td data-label="Due date">
                                <?= $request['due_date'] !== null ? esc($request['due_date']) : '-' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="registration-empty">You have not submitted any borrowing requests.</p>
        <?php endif; ?>
    </section>

    <?php if ($pages > 1): ?>
        <nav class="pagination student-portal-pagination" aria-label="Borrowing history pages">
            <span>Page <?= (int) $page ?> of <?= (int) $pages ?></span>
            <div>
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <a class="<?= $i === $page ? 'active' : '' ?>"
                       href="<?= esc($config['base_url']) ?>/student/borrowings?page=<?= $i ?>"
                       <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                <?php endfor; ?>
            </div>
        </nav>
    <?php endif; ?>
</section>
