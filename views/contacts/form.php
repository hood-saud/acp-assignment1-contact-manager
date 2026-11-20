<section class="card form-card">
    <a href="index.php">Back to contacts</a>
    <h1><?= e($title) ?></h1>
    <p class="muted">All three fields are required.</p>
    <?php if ($errors): ?>
        <p class="notice error" role="alert">Please correct the highlighted fields.</p>
    <?php endif; ?>
    <form action="<?= e($action) ?>" method="post">
        <?= csrf_field() ?>
        <label for="name">Name</label>
        <input id="name" name="name" value="<?= e($contact['name']) ?>" required minlength="2" maxlength="100" autocomplete="name" dir="auto" aria-describedby="name-error" aria-invalid="<?= isset($errors['name']) ? 'true' : 'false' ?>">
        <p class="field-error" id="name-error"><?= e($errors['name'] ?? '') ?></p>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($contact['email']) ?>" required maxlength="254" autocomplete="email" aria-describedby="email-error" aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>">
        <p class="field-error" id="email-error"><?= e($errors['email'] ?? '') ?></p>

        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="tel" value="<?= e($contact['phone']) ?>" required maxlength="25" autocomplete="tel" aria-describedby="phone-hint phone-error" aria-invalid="<?= isset($errors['phone']) ? 'true' : 'false' ?>">
        <p class="hint" id="phone-hint">Example: +966 50 123 4567</p>
        <p class="field-error" id="phone-error"><?= e($errors['phone'] ?? '') ?></p>

        <div class="form-actions">
            <button class="button" type="submit">Save contact</button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
</section>
