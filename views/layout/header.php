<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Contacts') ?> | Contact Manager</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <nav class="container" aria-label="Main navigation">
        <a class="brand" href="index.php">Contact Manager</a>
        <div class="nav-links">
            <a href="index.php">Contacts</a>
            <?php if (logged_in()): ?>
                <span class="muted">Signed in as <?= e($_SESSION['username']) ?></span>
                <form action="index.php?page=logout" method="post">
                    <?= csrf_field() ?>
                    <button class="button secondary small" type="submit">Log out</button>
                </form>
            <?php else: ?>
                <a class="button secondary small" href="index.php?page=login">Admin login</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<main class="container">
    <?php if (isset($_SESSION['message'])): ?>
        <p class="notice" role="status"><?= e($_SESSION['message']) ?></p>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
