<?php
$totalCopies = (int) $book['total_copies'];
$availableCopies = (int) $book['available_copies'];
$unavailableCopies = max(0, $totalCopies - $availableCopies);
$isActive = (int) $book['is_active'] === 1;
?>
<section class="book-details-page" aria-labelledby="book-details-title">
    <header class="book-page-heading">
        <div>
            <a class="book-back-link" href="<?= esc($config['base_url']) ?>/books">← Book catalogue</a>
            <p class="book-eyebrow">Catalogue record</p>
            <h1 id="book-details-title">Book details</h1>
        </div>
        <a class="book-primary-action" href="<?= esc($config['base_url']) ?>/books/<?= (int) $book['id'] ?>/edit">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path></svg>
            <span>Edit book</span>
        </a>
    </header>

    <?php if (!empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <article class="book-record-card">
        <div class="book-record-header">
            <img class="book-record-cover" src="<?= esc($config['base_url']) ?>/assets/images/book-cover.svg" alt="" aria-hidden="true">
            <div class="book-record-identity">
                <p class="book-record-category"><?= esc($book['category']) ?></p>
                <h2><?= esc($book['title']) ?></h2>
                <p>by <?= esc($book['author']) ?></p>
            </div>
            <div class="book-record-statuses">
                <span class="book-status <?= $isActive ? 'is-active' : 'is-inactive' ?>">
                    <span aria-hidden="true"></span><?= $isActive ? 'Active' : 'Inactive' ?>
                </span>
                <?php if ($isActive): ?>
                    <span class="book-availability-state <?= $availableCopies > 0 ? 'has-stock' : 'no-stock' ?>">
                        <?= $availableCopies > 0 ? 'Available to borrow' : 'Out of stock' ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="book-inventory-summary" aria-label="Book inventory">
            <div class="book-inventory-stat">
                <span>Total copies</span>
                <strong><?= $totalCopies ?></strong>
            </div>
            <div class="book-inventory-stat is-available">
                <span>Available copies</span>
                <strong><?= $availableCopies ?></strong>
            </div>
            <div class="book-inventory-stat">
                <span>Unavailable copies</span>
                <strong><?= $unavailableCopies ?></strong>
            </div>
        </div>

        <dl class="book-information-grid">
            <div>
                <dt>ISBN</dt>
                <dd><?= esc($book['isbn']) ?></dd>
            </div>
            <div>
                <dt>Publisher</dt>
                <dd><?= !empty($book['publisher']) ? esc((string) $book['publisher']) : 'Not provided' ?></dd>
            </div>
            <div>
                <dt>Publication year</dt>
                <dd><?= $book['publication_year'] !== null ? esc((string) $book['publication_year']) : 'Not provided' ?></dd>
            </div>
            <div>
                <dt>Borrowing records</dt>
                <dd><?= (int) $borrowingCount ?></dd>
            </div>
        </dl>
        <p class="book-inventory-note">Unavailable copies are total copies not currently available for loan.</p>
    </article>

    <div class="book-detail-actions" aria-label="Book actions">
        <?php if ($isActive): ?>
            <form method="post" action="<?= esc($config['base_url']) ?>/books/<?= (int) $book['id'] ?>/deactivate" onsubmit="return confirm('Deactivate this book? It will no longer be available for new loans.');">
                <?= csrf_field() ?>
                <button type="submit" class="book-deactivate-action">Deactivate book</button>
            </form>
        <?php endif; ?>
        <form method="post" action="<?= esc($config['base_url']) ?>/books/<?= (int) $book['id'] ?>/delete" onsubmit="return confirm('Permanently delete this book? Books with borrowing history cannot be deleted.');">
            <?= csrf_field() ?>
            <button type="submit" class="book-delete-action">Delete book</button>
        </form>
    </div>
</section>
