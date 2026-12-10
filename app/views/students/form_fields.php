<div class="form-grid student-form-grid">
    <div class="form-group">
        <label for="student_number">Student number</label>
        <input id="student_number" name="student_number" maxlength="30" value="<?= esc((string) ($student['student_number'] ?? '')) ?>" required>
        <?php if (!empty($errors['student_number'])): ?><small class="field-error"><?= esc($errors['student_number']) ?></small><?php endif; ?>
    </div>
    <div class="form-group">
        <label for="name">Name</label>
        <input id="name" name="name" maxlength="100" autocomplete="name" value="<?= esc((string) ($student['name'] ?? '')) ?>" required>
        <?php if (!empty($errors['name'])): ?><small class="field-error"><?= esc($errors['name']) ?></small><?php endif; ?>
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="191" autocomplete="email" value="<?= esc((string) ($student['email'] ?? '')) ?>" required>
        <?php if (!empty($errors['email'])): ?><small class="field-error"><?= esc($errors['email']) ?></small><?php endif; ?>
    </div>
    <div class="form-group">
        <label for="phone">Phone <span class="student-optional">(optional)</span></label>
        <input id="phone" name="phone" maxlength="30" autocomplete="tel" value="<?= esc((string) ($student['phone'] ?? '')) ?>">
    </div>
    <div class="form-group">
        <label for="department">Department</label>
        <input id="department" name="department" maxlength="100" value="<?= esc((string) ($student['department'] ?? '')) ?>" required>
        <?php if (!empty($errors['department'])): ?><small class="field-error"><?= esc($errors['department']) ?></small><?php endif; ?>
    </div>
    <div class="form-group">
        <label for="is_active">Status</label>
        <select id="is_active" name="is_active">
            <option value="1" <?= (int) ($student['is_active'] ?? 1) === 1 ? 'selected' : '' ?>>Active</option>
            <option value="0" <?= (int) ($student['is_active'] ?? 1) === 0 ? 'selected' : '' ?>>Inactive</option>
        </select>
    </div>
</div>
