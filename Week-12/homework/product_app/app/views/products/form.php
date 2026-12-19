<h1><?= htmlspecialchars($pageTitle) ?></h1>

<?php foreach ($errors as $error): ?>
    <div class="flash error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endforeach; ?>

<form
    method="POST"
    action="index.php?route=products/<?= isset($product['id']) ? 'update' : 'store' ?>"
    enctype="multipart/form-data"
    class="form-card"
>
    <?php if (isset($product['id'])): ?>
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <?php endif; ?>

    <label>Product Name</label>
    <input
        type="text"
        name="name"
        required
        value="<?= htmlspecialchars($product['name'] ?? '') ?>"
    >

    <label>Description</label>
    <textarea name="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

    <label>Price</label>
    <input
        type="number"
        name="price"
        min="0"
        step="0.01"
        required
        value="<?= htmlspecialchars((string)($product['price'] ?? '')) ?>"
    >

    <label>Category</label>
    <select name="category_id">
        <option value="0">Uncategorized</option>

        <?php foreach ($categories as $category): ?>
            <option
                value="<?= $category['id'] ?>"
                <?= ($product['category_id'] ?? '') == $category['id'] ? 'selected' : '' ?>
            >
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php if (!empty($product['image'])): ?>
        <label>Current Image</label>
        <img
            class="product-image"
            src="uploads/<?= htmlspecialchars($product['image']) ?>"
            alt="Current product image"
        >
    <?php endif; ?>

    <label>Product Image (Maximum 2 MB)</label>
    <input
        type="file"
        name="image"
        accept=".jpg,.jpeg,.png,.gif,.webp"
    >

    <button type="submit">
        <?= isset($product['id']) ? 'Update Product' : 'Save Product' ?>
    </button>

    <a class="btn secondary" href="index.php?route=products">
        Cancel
    </a>
</form>
