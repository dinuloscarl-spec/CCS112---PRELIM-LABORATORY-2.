<?php
// book_form.php - form fields shared by create.php and edit.php
// Expects: $old (current values) and $errors (field => message)
?>
<div class="form-group <?= isset($errors['title']) ? 'has-error' : '' ?>">
    <label for="title">Book Title <span class="req">*</span></label>
    <input type="text" id="title" name="title" maxlength="150" value="<?= e($old['title']) ?>" placeholder="e.g., Noli Me Tangere">
    <?php if (isset($errors['title'])): ?><small class="field-error"><?= e($errors['title']) ?></small><?php endif; ?>
</div>

<div class="form-group <?= isset($errors['author']) ? 'has-error' : '' ?>">
    <label for="author">Author <span class="req">*</span></label>
    <input type="text" id="author" name="author" maxlength="100" value="<?= e($old['author']) ?>" placeholder="e.g., Jose Rizal">
    <?php if (isset($errors['author'])): ?><small class="field-error"><?= e($errors['author']) ?></small><?php endif; ?>
</div>

<div class="form-row">
    <div class="form-group <?= isset($errors['isbn']) ? 'has-error' : '' ?>">
        <label for="isbn">ISBN <span class="req">*</span></label>
        <input type="text" id="isbn" name="isbn" maxlength="20" value="<?= e($old['isbn']) ?>" placeholder="e.g., 978-0-13-468599-1">
        <?php if (isset($errors['isbn'])): ?><small class="field-error"><?= e($errors['isbn']) ?></small><?php endif; ?>
    </div>

    <div class="form-group <?= isset($errors['category']) ? 'has-error' : '' ?>">
        <label for="category">Category <span class="req">*</span></label>
        <select id="category" name="category">
            <option value="">-- Select category --</option>
            <?php foreach (CATEGORIES as $cat): ?>
                <option value="<?= e($cat) ?>" <?= $old['category'] === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['category'])): ?><small class="field-error"><?= e($errors['category']) ?></small><?php endif; ?>
    </div>
</div>

<div class="form-row three">
    <div class="form-group <?= isset($errors['publication_year']) ? 'has-error' : '' ?>">
        <label for="publication_year">Publication Year <span class="req">*</span></label>
        <input type="number" id="publication_year" name="publication_year" min="1000" max="<?= (int)date('Y') ?>" value="<?= e($old['publication_year']) ?>" placeholder="e.g., 2018">
        <?php if (isset($errors['publication_year'])): ?><small class="field-error"><?= e($errors['publication_year']) ?></small><?php endif; ?>
    </div>

    <div class="form-group <?= isset($errors['copies']) ? 'has-error' : '' ?>">
        <label for="copies">Copies <span class="req">*</span></label>
        <input type="number" id="copies" name="copies" min="1" max="1000" value="<?= e($old['copies']) ?>">
        <?php if (isset($errors['copies'])): ?><small class="field-error"><?= e($errors['copies']) ?></small><?php endif; ?>
    </div>

    <div class="form-group <?= isset($errors['status']) ? 'has-error' : '' ?>">
        <label for="status">Status <span class="req">*</span></label>
        <select id="status" name="status">
            <?php foreach (STATUSES as $st): ?>
                <option value="<?= e($st) ?>" <?= $old['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['status'])): ?><small class="field-error"><?= e($errors['status']) ?></small><?php endif; ?>
    </div>
</div>
