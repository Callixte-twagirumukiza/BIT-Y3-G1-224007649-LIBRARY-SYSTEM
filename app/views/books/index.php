<section class="books-page" aria-labelledby="books-title">
    <header class="book-page-heading">
        <div>
            <p class="book-eyebrow">Collection</p>
            <h1 id="books-title"><?= esc($title) ?></h1>
            <p class="book-page-description">Browse and manage the University of Butare library catalogue.</p>
        </div>
        <a class="book-primary-action" href="<?= esc($config['base_url']) ?>/books/create">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
            <span>Add book</span>
        </a>
    </header>

    <?php if (!empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <section class="book-catalog-card" aria-labelledby="book-catalog-title">
        <div class="book-catalog-heading">
            <div>
                <h2 id="book-catalog-title">Book catalogue</h2>
                <p>Search by ISBN, title, author or category.</p>
            </div>
            <form method="get" action="<?= esc($config['base_url']) ?>/books" class="book-search-form">
                <label class="book-visually-hidden" for="book-search">Search books</label>
                <div class="book-search-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                    <input id="book-search" name="search" type="search" value="<?= esc($search) ?>" placeholder="Search catalogue...">
                </div>
                <button type="submit">Search</button>
                <?php if ($search !== ''): ?>
                    <a class="book-clear-search" href="<?= esc($config['base_url']) ?>/books">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-wrapper book-table-wrapper">
            <table class="book-table">
                <thead>
                    <tr>
                        <th scope="col">Book</th>
                        <th scope="col">ISBN</th>
                        <th scope="col">Category</th>
                        <th scope="col">Inventory</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="book-visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($books as $book):
                    $availableCopies = (int) $book['available_copies'];
                    $totalCopies = (int) $book['total_copies'];
                    $availabilityPercent = $totalCopies > 0
                        ? (int) round($availableCopies / $totalCopies * 100)
                        : 0;
                    $isActive = (int) $book['is_active'] === 1;
                ?>
                    <tr>
                        <td data-label="Book">
                            <div class="book-listing">
                                <img class="book-list-cover" src="<?= esc($config['base_url'] . book_cover_asset((string) $book['isbn'])) ?>" alt="" aria-hidden="true">
                                <span>
                                    <strong><?= esc($book['title']) ?></strong>
                                    <small><?= esc($book['author']) ?></small>
                                </span>
                            </div>
                        </td>
                        <td data-label="ISBN"><span class="book-isbn"><?= esc($book['isbn']) ?></span></td>
                        <td data-label="Category"><?= esc($book['category']) ?></td>
                        <td data-label="Inventory">
                            <div class="book-inventory">
                                <strong><?= $availableCopies ?> <span>/ <?= $totalCopies ?></span></strong>
                                <small>available copies</small>
                                <span class="book-inventory-track" aria-hidden="true">
                                    <span style="width: <?= $availabilityPercent ?>%"></span>
                                </span>
                            </div>
                        </td>
                        <td data-label="Status">
                            <span class="book-status <?= $isActive ? 'is-active' : 'is-inactive' ?>">
                                <span aria-hidden="true"></span><?= $isActive ? 'Active' : 'Inactive' ?>
                            </span>
                            <?php if ($isActive && $availableCopies === 0): ?>
                                <small class="book-status-note">Out of stock</small>
                            <?php endif; ?>
                        </td>
                        <td data-label="Actions" class="book-table-actions">
                            <a class="book-row-action" href="<?= esc($config['base_url']) ?>/books/<?= (int) $book['id'] ?>">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                <span>View</span>
                            </a>
                            <a class="book-row-action" href="<?= esc($config['base_url']) ?>/books/<?= (int) $book['id'] ?>/edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path></svg>
                                <span>Edit</span>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$books): ?>
                    <tr><td class="book-empty-cell" colspan="6"><?= $search !== '' ? 'No books match your search.' : 'The catalogue is empty. Add a book to get started.' ?></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php if ($pages > 1): ?>
        <nav class="pagination book-pagination" aria-label="Book pages">
            <span>Page <?= (int) $page ?> of <?= (int) $pages ?></span>
            <div>
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <a class="<?= $i === $page ? 'active' : '' ?>"
                       href="<?= esc($config['base_url']) ?>/books?<?= http_build_query(['search' => $search, 'page' => $i]) ?>"
                       <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                <?php endfor; ?>
            </div>
        </nav>
    <?php endif; ?>
</section>
