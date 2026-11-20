<section class="card form-card">
    <h1>Admin login</h1>
    <p class="muted">Sign in to add, edit and delete contacts.</p>
    <?php if ($error): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form action="index.php?page=login" method="post">
        <?= csrf_field() ?>
        <label for="username">Username</label>
        <input id="username" name="username" value="<?= e($username) ?>" required maxlength="50" autocomplete="username">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required maxlength="72" autocomplete="current-password">
        <div class="form-actions"><button class="button" type="submit">Log in</button></div>
    </form>
</section>
