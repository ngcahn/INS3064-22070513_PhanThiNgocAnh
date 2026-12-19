<h1>Category Management</h1>

<a class="btn" href="index.php?route=categories/create">
    Add Category
</a>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Description</th>
                <th>Products</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= $category['id'] ?></td>

                <td><?= htmlspecialchars($category['name']) ?></td>

                <td><?= htmlspecialchars($category['description'] ?? '') ?></td>

                <td><?= $category['product_count'] ?></td>

                <td class="actions">
                    <a href="index.php?route=categories/edit&id=<?= $category['id'] ?>">
                        Edit
                    </a>

                    <form
                        method="POST"
                        action="index.php?route=categories/delete"
                        onsubmit="return confirm('Delete this category?');"
                    >
                        <input
                            type="hidden"
                            name="id"
                            value="<?= $category['id'] ?>"
                        >

                        <button class="link-danger" type="submit">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
