<?php
$isReturned = $borrowing['status'] === 'returned';
$isOverdue = !$isReturned && $overdue_days > 0;
$isDueToday = !$isReturned && $borrowing['due_date'] === date('Y-m-d');
$dueStatus = $isReturned
    ? 'Returned'
    : ($isOverdue ? 'Overdue by ' . (int) $overdue_days . ' ' . ($overdue_days === 1 ? 'day' : 'days') : ($isDueToday ? 'Due today' : 'On track'));
$dueStatusClass = $isReturned ? 'is-returned' : ($isOverdue ? 'is-overdue' : ($isDueToday ? 'is-due-today' : 'is-on-track'));
$fineAssessed = !empty($borrowing['fine_assessed_at']);
$fineStateClass = match ($fine_details['state']) {
    'Unpaid' => 'is-unpaid',
    'Partially paid' => 'is-partial',
    'Fully paid' => 'is-paid',
    default => 'is-clear',
};
$fineProgress = $fine_details['fine'] > 0
    ? min(100, (int) round($fine_details['paid'] / $fine_details['fine'] * 100))
    : 0;
?>
<section class="borrowing-detail-page" aria-labelledby="borrowing-detail-title">
    <header class="borrowing-page-heading">
        <div>
            <a class="borrowing-back-link" href="<?= esc($config['base_url']) ?>/borrowings">← Borrowing records</a>
            <p class="borrowing-eyebrow">Circulation record #<?= (int) $borrowing['id'] ?></p>
            <h1 id="borrowing-detail-title"><?= esc($title) ?></h1>
        </div>
        <span class="borrowing-status <?= $isReturned ? 'is-returned' : ($isOverdue ? 'is-overdue' : 'is-borrowed') ?>">
            <span aria-hidden="true"></span><?= $isReturned ? 'Returned' : ($isOverdue ? 'Overdue' : 'Borrowed') ?>
        </span>
    </header>

    <?php if (!empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <div class="borrowing-detail-grid">
        <article class="borrowing-record-card borrowing-record-card--wide">
            <div class="borrowing-card-heading">
                <div>
                    <p class="borrowing-eyebrow">Loan information</p>
                    <h2>Borrowing record</h2>
                </div>
                <span class="borrowing-due-status <?= $dueStatusClass ?>"><?= esc($dueStatus) ?></span>
            </div>

            <div class="borrowing-parties">
                <section class="borrowing-party-card" aria-labelledby="borrowing-student-title">
                    <span class="borrowing-party-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 20a7 7 0 0 1 14 0"></path></svg>
                    </span>
                    <div>
                        <p id="borrowing-student-title">Student</p>
                        <h3><?= esc($borrowing['student_name']) ?></h3>
                        <small><?= esc($borrowing['student_number']) ?></small>
                        <?php if (!empty($borrowing['student_email'])): ?><small><?= esc($borrowing['student_email']) ?></small><?php endif; ?>
                    </div>
                </section>
                <section class="borrowing-party-card" aria-labelledby="borrowing-book-title">
                    <span class="borrowing-party-icon is-book" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"></path><path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20M8 7h8"></path></svg>
                    </span>
                    <div>
                        <p id="borrowing-book-title">Book</p>
                        <h3><?= esc($borrowing['book_title']) ?></h3>
                        <small>ISBN <?= esc($borrowing['isbn']) ?></small>
                    </div>
                </section>
            </div>

            <dl class="borrowing-detail-list">
                <div><dt>Borrowed on</dt><dd><time><?= esc(substr((string) $borrowing['borrowed_at'], 0, 16)) ?></time></dd></div>
                <div><dt>Due date</dt><dd><time><?= esc($borrowing['due_date']) ?></time></dd></div>
                <div><dt>Returned on</dt><dd><?= $borrowing['returned_at'] ? esc(substr((string) $borrowing['returned_at'], 0, 16)) : 'Not yet returned' ?></dd></div>
                <div><dt>Overdue days</dt><dd><?= (int) $overdue_days ?></dd></div>
            </dl>
        </article>

        <article class="borrowing-record-card borrowing-fine-card">
            <div class="borrowing-card-heading">
                <div>
                    <p class="borrowing-eyebrow">Fine management</p>
                    <h2>Fine summary</h2>
                </div>
                <span class="borrowing-fine-state <?= $fineStateClass ?>"><?= esc($fine_details['state']) ?></span>
            </div>

            <div class="borrowing-fine-metrics">
                <div>
                    <span><?= $fineAssessed ? 'Assessed fine' : 'Estimated fine' ?></span>
                    <strong><?= number_format($fine_details['fine'], 2) ?> <small>RWF</small></strong>
                </div>
                <div>
                    <span>Amount paid</span>
                    <strong><?= number_format($fine_details['paid'], 2) ?> <small>RWF</small></strong>
                </div>
                <div class="is-outstanding">
                    <span>Outstanding balance</span>
                    <strong><?= number_format($fine_details['outstanding'], 2) ?> <small>RWF</small></strong>
                </div>
            </div>

            <div class="borrowing-payment-progress" role="img" aria-label="Fine payment progress: <?= $fineProgress ?> percent paid">
                <span style="width: <?= $fineProgress ?>%"></span>
            </div>
            <p class="borrowing-fine-note">
                <?= $fineAssessed
                    ? 'Fine assessed ' . esc(substr((string) $borrowing['fine_assessed_at'], 0, 10)) . '.'
                    : 'Any overdue amount shown is an estimate until it is assessed.' ?>
                <?php if (!empty($borrowing['fine_paid_at'])): ?>Payment completed <?= esc(substr((string) $borrowing['fine_paid_at'], 0, 10)) ?>.<?php endif; ?>
            </p>

            <?php if ($fineAssessed && $fine_details['fine'] > 0 && $fine_details['outstanding'] > 0): ?>
                <form method="post" action="<?= esc($config['base_url']) ?>/borrowings/<?= (int) $borrowing['id'] ?>/pay" class="borrowing-payment-form" onsubmit="return confirm('Record this fine payment?');">
                    <?= csrf_field() ?>
                    <h3>Record a payment</h3>
                    <div class="form-group">
                        <label for="payment_amount">Payment amount (RWF)</label>
                        <input id="payment_amount" name="payment_amount" type="number" min="0.01" step="0.01" max="<?= esc(number_format($fine_details['outstanding'], 2, '.', '')) ?>" required>
                        <small class="borrowing-field-hint">Maximum payment: <?= number_format($fine_details['outstanding'], 2) ?> RWF.</small>
                    </div>
                    <button type="submit" class="borrowing-primary-action">Record payment</button>
                </form>
            <?php elseif (!$fineAssessed && $fine_details['outstanding'] > 0): ?>
                <p class="borrowing-payment-pending">Payment will be available once this fine has been assessed.</p>
            <?php elseif ($fine_details['state'] === 'No fine'): ?>
                <p class="borrowing-no-fine">No fine is due for this borrowing.</p>
            <?php endif; ?>
        </article>

        <?php if (!$isReturned): ?>
            <article class="borrowing-return-card borrowing-record-card">
                <div>
                    <p class="borrowing-eyebrow">Return processing</p>
                    <h2>Complete this loan</h2>
                    <p>Confirm the book has been returned. Available stock will be restored and any overdue fine assessed.</p>
                </div>
                <form method="post" action="<?= esc($config['base_url']) ?>/borrowings/<?= (int) $borrowing['id'] ?>/return" onsubmit="return confirm('Record this book return?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="borrowing-primary-action">Record book return</button>
                </form>
            </article>
        <?php endif; ?>
    </div>
</section>
