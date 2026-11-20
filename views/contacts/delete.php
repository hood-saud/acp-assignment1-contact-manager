<section class="card form-card">
    <h1>Delete contact</h1>
    <p>Delete <strong><bdi><?= e($contact['name']) ?></bdi></strong> from your contacts?</p>
    <p class="muted">This cannot be undone.</p>
    <form action="index.php?page=delete&amp;id=<?= e($contact['id']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-actions">
            <button class="button danger" type="submit">Delete contact</button>
            <a href="index.php">Cancel</a>
        </div>
    </form>
</section>
