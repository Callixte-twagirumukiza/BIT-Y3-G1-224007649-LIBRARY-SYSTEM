<div class="form-grid book-form-grid">
    <?php
    $fields = [
        'isbn' => ['ISBN', 'text', 20],
        'title' => ['Title', 'text', 255],
        'author' => ['Author', 'text', 255],
        'category' => ['Category', 'text', 100],
        'publisher' => ['Publisher', 'text', 150],
        'publication_year' => ['Publication year', 'number', null],
        'total_copies' => ['Total copies', 'number', null],
        'available_copies' => ['Available copies', 'number', null],
    ];
    foreach ($fields as $field => [$label, $type, $maxLength]):
        $constraints = match ($field) {
            'publication_year' => 'min="1000" max="2100" step="1"',
            'total_copies' => 'min="1" step="1"',
            'available_copies' => 'min="0" step="1"',
            default => '',
        };
    ?>
        <div class="form-group">
            <label for="<?= esc($field) ?>">
                <?= esc($label) ?>
                <?php if (!in_array($field, ['publisher', 'publication_year'], true)): ?><span class="book-required" aria-hidden="true">*</span><?php endif; ?>
            </label>
            <input id="<?= esc($field) ?>" name="<?= esc($field) ?>" type="<?= esc($type) ?>"
                <?= $maxLength !== null ? 'maxlength="' . (int) $maxLength . '"' : '' ?>
                <?= $constraints ?>
                value="<?= esc((string) ($book[$field] ?? ($field === 'total_copies' ? '1' : ($field === 'available_copies' ? '1' : '')))) ?>"
                <?= in_array($field, ['isbn', 'title', 'author', 'category', 'total_copies', 'available_copies'], true) ? 'required' : '' ?>
                <?= !empty($errors[$field]) ? 'aria-invalid="true"' : '' ?>>
            <?php if (!empty($errors[$field])): ?><small class="field-error" role="alert"><?= esc($errors[$field]) ?></small><?php endif; ?>
            <?php if ($field === 'available_copies'): ?><small class="book-field-hint">Cannot exceed total copies; current loans further limit available stock.</small><?php endif; ?>
        </div>
    <?php endforeach; ?>
    <div class="form-group">
        <label for="is_active">Catalogue status</label>
        <select id="is_active" name="is_active">
            <option value="1" <?= (int) ($book['is_active'] ?? 1) === 1 ? 'selected' : '' ?>>Active</option>
            <option value="0" <?= (int) ($book['is_active'] ?? 1) === 0 ? 'selected' : '' ?>>Inactive</option>
        </select>
    </div>
</div>
