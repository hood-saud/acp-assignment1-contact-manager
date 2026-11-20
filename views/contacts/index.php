<div class="page-heading">
    <div>
        <h1>Contacts</h1>
        <p class="muted"><?= count($contacts) ?> saved contact<?= count($contacts) === 1 ? '' : 's' ?></p>
    </div>
    <?php if (logged_in()): ?>
        <a class="button" href="index.php?page=create">Add contact</a>
    <?php endif; ?>
</div>
<?php if (!logged_in()): ?>
    <p class="notice neutral">You can view contacts. Sign in as the administrator to make changes.</p>
<?php endif; ?>
<?php if (!$contacts): ?>
    <section class="card empty">
        <h2>No contacts yet</h2>
        <p class="muted">Contacts will appear here after the administrator adds them.</p>
    </section>
<?php else: ?>
    <div class="card table-wrap" tabindex="0" role="region" aria-label="Contacts table">
        <table>
            <caption class="sr-only">Saved contacts, most recently added first</caption>
            <thead>
                <tr>
                    <th scope="col">Name</th><th scope="col">Email</th>
                    <th scope="col">Phone</th><th scope="col">Created</th>
                    <?php if (logged_in()): ?><th scope="col">Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td class="contact-name"><bdi><?= e($contact['name']) ?></bdi></td>
                        <td><?= e($contact['email']) ?></td>
                        <td class="nowrap"><?= e($contact['phone']) ?></td>
                        <td class="nowrap"><?= e($contact['created_at']) ?></td>
                        <?php if (logged_in()): ?>
                            <td class="actions">
                                <a href="index.php?page=edit&amp;id=<?= e($contact['id']) ?>">Edit<span class="sr-only"> <?= e($contact['name']) ?></span></a>
                                <a class="danger-link" href="index.php?page=delete&amp;id=<?= e($contact['id']) ?>">Delete<span class="sr-only"> <?= e($contact['name']) ?></span></a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
