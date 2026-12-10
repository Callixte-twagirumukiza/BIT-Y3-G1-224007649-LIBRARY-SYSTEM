<div class="librarian-profile header-profile">
    <span class="librarian-profile-avatar" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21a8 8 0 0 0-16 0"></path>
            <circle cx="12" cy="8" r="4"></circle>
        </svg>
    </span>
    <span class="librarian-profile-copy">
        <strong><?= esc((string) $student['name']) ?></strong>
        <small><?= esc((string) $student['email']) ?></small>
    </span>
</div>
