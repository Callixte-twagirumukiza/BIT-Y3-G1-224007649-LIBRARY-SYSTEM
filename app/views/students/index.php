<section class="students-page" aria-labelledby="students-title">
    <header class="student-page-heading">
        <div>
            <p class="student-eyebrow">Directory</p>
            <h1 id="students-title"><?= esc($title) ?></h1>
            <p class="student-page-description">Search and manage student records across the library.</p>
        </div>
        <a class="student-primary-action" href="<?= esc($config['base_url']) ?>/students/create">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
            <span>Add student</span>
        </a>
    </header>

    <?php if (!empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <section class="student-list-card" aria-labelledby="student-directory-title">
        <div class="student-list-heading">
            <div>
                <h2 id="student-directory-title">Student directory</h2>
                <p>Find a student by number, name, email or department.</p>
            </div>
            <form method="get" action="<?= esc($config['base_url']) ?>/students" class="student-search-form">
                <label class="student-visually-hidden" for="student-search">Search students</label>
                <div class="student-search-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                    <input id="student-search" name="search" type="search" value="<?= esc($search) ?>" placeholder="Search students...">
                </div>
                <button type="submit">Search</button>
                <?php if ($search !== ''): ?>
                    <a class="student-clear-search" href="<?= esc($config['base_url']) ?>/students">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-wrapper student-table-wrapper">
            <table class="student-table">
                <thead>
                    <tr>
                        <th scope="col">Student number</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Department</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="student-visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td data-label="Student number"><?= esc($student['student_number']) ?></td>
                        <td data-label="Name"><strong><?= esc($student['name']) ?></strong></td>
                        <td data-label="Email"><?= esc($student['email']) ?></td>
                        <td data-label="Department"><?= esc($student['department']) ?></td>
                        <td data-label="Status">
                            <span class="student-status <?= $student['is_active'] ? 'is-active' : 'is-inactive' ?>">
                                <span aria-hidden="true"></span><?= $student['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td data-label="Actions" class="student-table-actions">
                            <a class="student-row-action" href="<?= esc($config['base_url']) ?>/students/<?= (int) $student['id'] ?>">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                <span>View</span>
                            </a>
                            <a class="student-row-action" href="<?= esc($config['base_url']) ?>/students/<?= (int) $student['id'] ?>/edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path></svg>
                                <span>Edit</span>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$students): ?>
                    <tr><td class="student-empty-cell" colspan="6"><?= $search !== '' ? 'No students match your search.' : 'No student records are available yet.' ?></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php if ($pages > 1): ?>
        <nav class="pagination student-pagination" aria-label="Student pages">
            <span>Page <?= (int) $page ?> of <?= (int) $pages ?></span>
            <div>
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <a class="<?= $i === $page ? 'active' : '' ?>"
                       href="<?= esc($config['base_url']) ?>/students?<?= http_build_query(['search' => $search, 'page' => $i]) ?>"
                       <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                <?php endfor; ?>
            </div>
        </nav>
    <?php endif; ?>
</section>
