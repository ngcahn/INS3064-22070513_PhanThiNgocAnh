<h1><?= htmlspecialchars($pageTitle) ?></h1>

<?php foreach ($errors as $error): ?>
    <div class="flash error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endforeach; ?>

<form
    method="POST"
    action="index.php?route=categories/<?= isset($category['id']) ? 'update' : 'store' ?>"
    class="form-card"
>
    <?php if (isset($category['id'])): ?>
        <input type="hidden" name="id" value="<?= $category['id'] ?>">
    <?php endif; ?>

    <label>Category Name</label>
    <input
        type="text"
        name="name"
        required
        value="<?= htmlspecialchars($category['name'] ?? '') ?>"
    >

    <label>Description</label>
    <textarea name="description"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>

    <button type="submit">
        <?= isset($category['id']) ? 'Update Category' : 'Save Category' ?>
    </button>

    <a class="btn secondary" href="index.php?route=categories">
        Cancel
    </a>
</form>
