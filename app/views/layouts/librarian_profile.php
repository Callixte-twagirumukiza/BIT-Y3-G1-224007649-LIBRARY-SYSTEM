<div class="librarian-profile <?= esc($profileClass) ?>">
    <span class="librarian-profile-avatar">
        <img class="librarian-profile-photo"
             src="<?= esc($config['base_url']) ?>/assets/images/callixte.jpg"
             alt="Librarian profile picture">
        <svg class="librarian-profile-fallback" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
            <path d="M20 21a8 8 0 0 0-16 0"></path>
            <circle cx="12" cy="8" r="4"></circle>
        </svg>
    </span>
    <span class="librarian-profile-copy">
        <strong><?= esc((string) ($librarian['name'] ?? 'Librarian')) ?></strong>
        <small><?= esc((string) ($librarian['email'] ?? '')) ?></small>
    </span>
</div>
