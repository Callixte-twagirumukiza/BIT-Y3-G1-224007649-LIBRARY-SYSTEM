<section class="reports-page" aria-labelledby="reports-title">
    <header class="report-page-heading">
        <div>
            <p class="report-eyebrow">Library insights</p>
            <h1 id="reports-title"><?= esc($title) ?></h1>
            <p class="report-page-description">Filter borrowing activity and review fine balances.</p>
        </div>
    </header>
    <form method="get" action="<?= esc($config['base_url']) ?>/reports" class="report-filter report-filter-card">
        <div class="form-group">
            <label for="student_id">Student</label>
            <select id="student_id" name="student_id">
                <option value="">All students</option>
                <?php foreach ($students as $student): ?>
                    <option value="<?= (int) $student['id'] ?>" <?= (string) $filters['student_id'] === (string) $student['id'] ? 'selected' : '' ?>><?= esc($student['name']) ?> (<?= esc($student['student_number']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="book_id">Book</label>
            <select id="book_id" name="book_id">
                <option value="">All books</option>
                <?php foreach ($books as $book): ?>
                    <option value="<?= (int) $book['id'] ?>" <?= (string) $filters['book_id'] === (string) $book['id'] ? 'selected' : '' ?>><?= esc($book['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All statuses</option>
                <option value="borrowed" <?= $filters['status'] === 'borrowed' ? 'selected' : '' ?>>Currently borrowed</option>
                <option value="returned" <?= $filters['status'] === 'returned' ? 'selected' : '' ?>>Returned</option>
            </select>
        </div>
        <div class="form-group">
            <label for="fine_status">Fine status</label>
            <select id="fine_status" name="fine_status">
                <option value="">All fines</option>
                <?php foreach (['no_fine' => 'No fine', 'unpaid' => 'Unpaid', 'partial' => 'Partially paid', 'paid' => 'Fully paid', 'outstanding' => 'Outstanding', 'overdue' => 'Overdue'] as $value => $label): ?>
                    <option value="<?= esc($value) ?>" <?= $filters['fine_status'] === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="from_date">Borrowed from</label>
            <input id="from_date" name="from_date" type="date" value="<?= esc($filters['from_date']) ?>">
        </div>
        <div class="form-group">
            <label for="to_date">Borrowed to</label>
            <input id="to_date" name="to_date" type="date" value="<?= esc($filters['to_date']) ?>">
        </div>
        <button type="submit" class="button-primary">Apply Filters</button>
    </form>
    <p class="report-result-count"><?= (int) $total ?> record(s) found.</p>
    <section class="report-results-card" aria-label="Borrowing report results">
      <div class="table-wrapper report-table-wrapper">
        <table class="report-table">
            <thead><tr><th>Student</th><th>Book</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th><th>Total Fine</th><th>Paid</th><th>Outstanding</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row):
                $fine = (float) $row['fine_amount'];
                $paid = (float) $row['fine_paid_amount'];
                $outstanding = (float) $row['outstanding'];
                $state = $fine <= 0 ? 'No fine' : ($paid <= 0 ? 'Unpaid' : ($outstanding > 0 ? 'Partially paid' : 'Fully paid'));
            ?>
                <tr>
                    <td data-label="Student"><strong><?= esc($row['student_name']) ?></strong><small><?= esc($row['student_number']) ?></small></td>
                    <td data-label="Book"><strong><?= esc($row['book_title']) ?></strong><small><?= esc($row['isbn']) ?></small></td>
                    <td data-label="Borrowed"><?= esc(substr((string) $row['borrowed_at'], 0, 10)) ?></td>
                    <td data-label="Due"><?= esc($row['due_date']) ?></td>
                    <td data-label="Returned"><?= esc((string) ($row['returned_at'] ? substr((string) $row['returned_at'], 0, 10) : 'Not returned')) ?></td>
                    <td data-label="Status"><?= esc($row['status']) ?><small><?= esc($state) ?></small></td>
                    <td data-label="Total fine"><?= number_format($fine, 2) ?> RWF</td>
                    <td data-label="Paid"><?= number_format($paid, 2) ?> RWF</td>
                    <td data-label="Outstanding"><?= number_format($outstanding, 2) ?> RWF</td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td class="report-empty-cell" colspan="9">No report records found.</td></tr><?php endif; ?>
            </tbody>
        </table>
      </div>
    </section>
    <?php if ($pages > 1): ?>
        <nav class="pagination report-pagination" aria-label="Report pages">
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a class="<?= $i === $page ? 'active' : '' ?>"
                   href="<?= esc($config['base_url']) ?>/reports?<?= http_build_query(array_merge($filters, ['page' => $i])) ?>"
                   <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</section>
