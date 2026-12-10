<section class="borrowing-form-page" aria-labelledby="borrowing-form-title">
    <header class="borrowing-page-heading">
        <div>
            <a class="borrowing-back-link" href="<?= esc($config['base_url']) ?>/borrowings">← Borrowing records</a>
            <p class="borrowing-eyebrow">Circulation desk</p>
            <h1 id="borrowing-form-title"><?= esc($title) ?></h1>
            <p class="borrowing-page-description">Select an active student and an available title to record a loan.</p>
        </div>
    </header>

    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <form method="post" action="<?= esc($config['base_url']) ?>/borrowings" class="borrowing-form-card">
        <?= csrf_field() ?>
        <div class="form-grid borrowing-form-grid">
            <div class="form-group">
                <label for="student_id">Student <span aria-hidden="true">*</span></label>
                <select id="student_id" name="student_id" required>
                    <option value="">Select an active student</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= (int) $student['id'] ?>">
                            <?= esc($student['name']) ?> - <?= esc($student['student_number']) ?> - <?= esc($student['department']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!$students): ?><small class="borrowing-field-hint">There are no active students available to borrow.</small><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="book_id">Book <span aria-hidden="true">*</span></label>
                <select id="book_id" name="book_id" required>
                    <option value="">Select an available book</option>
                    <?php foreach ($books as $book): ?>
                        <option value="<?= (int) $book['id'] ?>">
                            <?= esc($book['title']) ?> - <?= esc($book['author']) ?> (ISBN <?= esc($book['isbn']) ?>; <?= (int) $book['available_copies'] ?> of <?= (int) $book['total_copies'] ?> available)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!$books): ?><small class="borrowing-field-hint">No active books currently have available copies.</small><?php else: ?><small class="borrowing-field-hint">Only active books with available copies are shown.</small><?php endif; ?>
            </div>
        </div>

        <div class="borrowing-due-date-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 11h18"></path></svg>
            <span><strong>14-day loan period</strong><small>The due date is set automatically to 14 days from today.</small></span>
        </div>

        <div class="borrowing-form-actions">
            <a class="borrowing-secondary-action" href="<?= esc($config['base_url']) ?>/borrowings">Cancel</a>
            <button type="submit" class="borrowing-primary-action">Record borrowing</button>
        </div>
    </form>
</section>
