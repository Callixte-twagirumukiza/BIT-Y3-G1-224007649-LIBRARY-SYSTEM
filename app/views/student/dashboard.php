<section class="student-portal-page" aria-labelledby="student-dashboard-title">
    <header class="student-portal-welcome">
        <p class="student-portal-eyebrow">Student portal</p>
        <h1 id="student-dashboard-title">Welcome, <?= esc($student['name']) ?></h1>
        <p>Browse books, request loans, and review your library activity.</p>
    </header>

    <section class="student-account-card" aria-labelledby="student-account-title">
        <div class="student-account-heading">
            <div>
                <h2 id="student-account-title">Account information</h2>
                <p>Your account is linked to your student record.</p>
            </div>
            <span class="student-account-status">Approved and active</span>
        </div>
        <dl class="student-account-details">
            <div><dt>Name</dt><dd><?= esc($student['name']) ?></dd></div>
            <div><dt>Registration number</dt><dd><?= esc($student['student_number']) ?></dd></div>
            <div><dt>Email</dt><dd><?= esc($student['email']) ?></dd></div>
            <div><dt>Department</dt><dd><?= esc($student['department']) ?></dd></div>
        </dl>
    </section>

    <section class="student-portal-links" aria-label="Student library pages">
        <a class="student-portal-link" href="<?= esc($config['base_url']) ?>/student/books">
            <strong>Available books</strong>
            <span>Browse active titles with copies available to borrow.</span>
            <span class="student-portal-link-arrow" aria-hidden="true">→</span>
        </a>
        <a class="student-portal-link" href="<?= esc($config['base_url']) ?>/student/borrowings">
            <strong>Borrowing history &amp; requests</strong>
            <span>Review your current loans, due dates, fines, and request decisions.</span>
            <span class="student-portal-link-arrow" aria-hidden="true">→</span>
        </a>
    </section>
</section>
