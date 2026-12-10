<section class="student-portal-page" aria-labelledby="student-books-title">
    <header class="student-portal-welcome">
        <p class="student-portal-eyebrow">Catalogue</p>
        <h1 id="student-books-title"><?= esc($title) ?></h1>
        <p>These active titles currently have copies available.</p>
    </header>

    <?php if (!empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <section class="student-account-card">
        <?php if ($books): ?>
            <div class="student-catalog-grid">
                <?php foreach ($books as $book): ?>
                    <article class="student-catalog-card">
                        <div class="student-catalog-book-heading">
                            <img class="student-catalog-cover" src="<?= esc($config['base_url'] . book_cover_asset((string) $book['isbn'])) ?>" alt="" aria-hidden="true">
                            <div class="student-catalog-book-copy">
                                <span class="student-catalog-category"><?= esc($book['category']) ?></span>
                                <h2><?= esc($book['title']) ?></h2>
                                <p><?= esc($book['author']) ?></p>
                            </div>
                        </div>
                        <dl>
                            <div><dt>ISBN</dt><dd><?= esc($book['isbn']) ?></dd></div>
                            <div><dt>Available copies</dt><dd><?= (int) $book['available_copies'] ?></dd></div>
                        </dl>
                        <?php if (in_array((int) $book['id'], $pendingRequestBookIds, true)): ?>
                            <p class="student-request-pending">Request pending librarian review</p>
                        <?php else: ?>
                            <form method="post" action="<?= esc($config['base_url']) ?>/student/borrow-requests"
                                  class="student-request-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="book_id" value="<?= (int) $book['id'] ?>">
                                <button type="submit" class="borrowing-primary-action">Request to Borrow</button>
                            </form>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="registration-empty">There are no available books at the moment.</p>
        <?php endif; ?>
    </section>

    <?php if ($pages > 1): ?>
        <nav class="pagination student-portal-pagination" aria-label="Available book pages">
            <span>Page <?= (int) $page ?> of <?= (int) $pages ?></span>
            <div>
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <a class="<?= $i === $page ? 'active' : '' ?>"
                       href="<?= esc($config['base_url']) ?>/student/books?page=<?= $i ?>"
                       <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                <?php endfor; ?>
            </div>
        </nav>
    <?php endif; ?>
</section>
