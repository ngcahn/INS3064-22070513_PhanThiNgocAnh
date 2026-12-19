<h1>Product Management</h1>

<div class="toolbar">
    <a class="btn" href="index.php?route=products/create">
        Add Product
    </a>
</div>

<form method="GET" action="index.php" class="filter-form">

    <input type="hidden" name="route" value="products">

    <input
        type="text"
        name="search"
        placeholder="Search product name..."
        value="<?= htmlspecialchars($search) ?>"
    >

    <select name="category_id">
        <option value="0">All Categories</option>

        <?php foreach ($categories as $category): ?>
            <option
                value="<?= $category['id'] ?>"
                <?= $categoryId == $category['id'] ? 'selected' : '' ?>
            >
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Search / Filter</button>

    <a class="btn secondary" href="index.php?route=products">
        Reset
    </a>

</form>

<p>Total products: <?= $total ?></p>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product['id'] ?></td>

                <td>
                    <?php if ($product['image']): ?>
                        <img
                            class="product-image"
                            src="uploads/<?= htmlspecialchars($product['image']) ?>"
                            alt="Product image"
                        >
                    <?php else: ?>
                        No image
                    <?php endif; ?>
                </td>

                <td><?= htmlspecialchars($product['name']) ?></td>

                <td>
                    <?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?>
                </td>

                <td>
                    <?= number_format((float) $product['price'], 2) ?>
                </td>

                <td class="actions">
                    <a href="index.php?route=products/edit&id=<?= $product['id'] ?>">
                        Edit
                    </a>

                    <form
                        method="POST"
                        action="index.php?route=products/delete"
                        onsubmit="return confirm('Delete this product?');"
                    >
                        <input
                            type="hidden"
                            name="id"
                            value="<?= $product['id'] ?>"
                        >

                        <button class="link-danger" type="submit">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

        <?php if (!$products): ?>
            <tr>
                <td colspan="6">No products found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="pagination">

    <?php if ($page > 1): ?>
        <a href="index.php?route=products&page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&category_id=<?= $categoryId ?>">
            Previous
        </a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a
            href="index.php?route=products&page=<?= $i ?>&search=<?= urlencode($search) ?>&category_id=<?= $categoryId ?>"
            class="<?= $page === $i ? 'active' : '' ?>"
        >
            <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="index.php?route=products&page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&category_id=<?= $categoryId ?>">
            Next
        </a>
    <?php endif; ?>

</div>
