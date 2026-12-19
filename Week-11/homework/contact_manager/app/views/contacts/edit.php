
<h2>Edit Contact</h2>

<form method="POST" action="?route=update" class="contact-form">
    <input type="hidden" name="id" value="<?= (int)$contact['id'] ?>">

    <label>Name</label>
    <input type="text" name="name" value="<?= e($contact['name']) ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= e($contact['email']) ?>">

    <label>Phone</label>
    <input type="text" name="phone" value="<?= e($contact['phone']) ?>">

    <label>Group</label>
    <select name="group_name">
        <?php foreach (['General', 'Family', 'Friends', 'Work', 'Other'] as $item): ?>
            <option value="<?= e($item) ?>" <?= $contact['group_name'] === $item ? 'selected' : '' ?>>
                <?= e($item) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Notes</label>
    <textarea name="notes"><?= e($contact['notes']) ?></textarea>

    <button type="submit">Update Contact</button>
    <a href="index.php">Cancel</a>
</form>
