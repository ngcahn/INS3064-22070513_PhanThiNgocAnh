
<?php ob_start(); ?>

<div class="page-heading">
    <h2>Contact List</h2>
    <a class="button" href="?route=create">Add Contact</a>
</div>

<form method="GET" action="index.php" class="filter-form">
    <input type="hidden" name="route" value="">

    <input
        type="text"
        name="search"
        placeholder="Search name or email"
        value="<?= e($search) ?>"
    >

    <select name="group">
        <option value="">All Groups</option>
        <?php foreach (['Family', 'Friends', 'Work', 'Other', 'General'] as $item): ?>
            <option value="<?= e($item) ?>" <?= $group === $item ? 'selected' : '' ?>>
                <?= e($item) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="sort">
        <?php foreach (['name', 'email', 'phone', 'group_name', 'created_at'] as $item): ?>
            <option value="<?= e($item) ?>" <?= $sort === $item ? 'selected' : '' ?>>
                <?= e(ucwords(str_replace('_', ' ', $item))) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="direction">
        <option value="ASC" <?= $direction === 'ASC' ? 'selected' : '' ?>>Ascending</option>
        <option value="DESC" <?= $direction === 'DESC' ? 'selected' : '' ?>>Descending</option>
    </select>

    <button type="submit">Apply</button>
</form>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Group</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php if (empty($contacts)): ?>
            <tr>
                <td colspan="5">No contacts found.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td><?= e($contact['name']) ?></td>
                    <td><?= e($contact['email']) ?></td>
                    <td><?= e($contact['phone']) ?></td>
                    <td><?= e($contact['group_name']) ?></td>
                    <td>
                        <a href="?route=edit&id=<?= (int)$contact['id'] ?>">Edit</a>

                        <form method="POST" action="?route=delete" class="inline-form"
                              onsubmit="return confirm('Delete this contact?');">
                            <input type="hidden" name="id" value="<?= (int)$contact['id'] ?>">
                            <button type="submit" class="delete-button">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>
