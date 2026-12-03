
<?php
// INS3064 Week 10 Exercise
// Student: Phan Thi Ngoc Anh
// Student ID: 22070513
// Date: 2026-12-03

error_reporting(E_ALL);

$host = 'localhost';
$dbname = 'store_db';
$username = 'root';
$password = '';

$pdo = null;
$error = '';
$success = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed. Please check your MySQL settings.');
}

function escape($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirectToList()
{
    header('Location: session10_exercise.php');
    exit;
}

$action = $_GET['action'] ?? 'list';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$categories = [
    'Electronics',
    'Books',
    'Furniture',
    'Stationery',
    'Accessories'
];

// ==========================================
// EXERCISE B: DELETE
// ==========================================

if ($action === 'delete') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $deleteId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($deleteId && $deleteId > 0) {
            $stmt = $pdo->prepare(
                'DELETE FROM products WHERE id = :id'
            );
            $stmt->execute(['id' => $deleteId]);

            redirectToList();
        }

        $error = 'Invalid product ID.';
    }

    if (!$id || $id < 1) {
        $error = 'Invalid product ID.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT * FROM products WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        if (!$product) {
            $error = 'Product not found.';
        }
    }
}

// ==========================================
// EXERCISE B: ADD
// ==========================================

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $category = $_POST['category'] ?? '';

    if ($name === '') {
        $error = 'Product name is required.';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Price must be greater than zero.';
    } elseif (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
        $error = 'Stock must be a non-negative integer.';
    } elseif (!in_array($category, $categories, true)) {
        $error = 'Please select a valid category.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO products
            (name, description, price, stock, category)
            VALUES (:name, :description, :price, :stock, :category)'
        );

        $stmt->execute([
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'stock' => $stock,
            'category' => $category
        ]);

        redirectToList();
    }
}

// ==========================================
// EXERCISE B: EDIT
// ==========================================

if ($action === 'edit') {
    if (!$id || $id < 1) {
        $error = 'Invalid product ID.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT * FROM products WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        if (!$product) {
            $error = 'Product not found.';
        }
    }

    if (
        $_SERVER['REQUEST_METHOD'] === 'POST'
        && empty($error)
    ) {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = $_POST['price'] ?? '';
        $stock = $_POST['stock'] ?? '';
        $category = $_POST['category'] ?? '';

        if ($name === '') {
            $error = 'Product name is required.';
        } elseif (!is_numeric($price) || $price <= 0) {
            $error = 'Price must be greater than zero.';
        } elseif (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
            $error = 'Stock must be a non-negative integer.';
        } elseif (!in_array($category, $categories, true)) {
            $error = 'Please select a valid category.';
        } else {
            $stmt = $pdo->prepare(
                'UPDATE products
                SET name = :name,
                    description = :description,
                    price = :price,
                    stock = :stock,
                    category = :category
                WHERE id = :id'
            );

            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
                'category' => $category,
                'id' => $id
            ]);

            redirectToList();
        }
    }
}

// ==========================================
// EXERCISE C: SEARCH AND PAGINATION
// ==========================================

$search = trim($_GET['search'] ?? '');
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = '';
$params = [];

if ($action === 'list' && $search !== '') {
    $where = 'WHERE name LIKE :search';
    $params['search'] = '%' . $search . '%';
}

$total = 0;
$totalPages = 1;
$products = [];

if ($action === 'list') {
    $countStmt = $pdo->prepare(
        "SELECT COUNT(*) FROM products $where"
    );
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    $totalPages = max(1, (int)ceil($total / $perPage));

    if ($page > $totalPages) {
        $page = $totalPages;
        $offset = ($page - 1) * $perPage;
    }

    $stmt = $pdo->prepare(
        "SELECT * FROM products
        $where
        ORDER BY name ASC
        LIMIT :offset, :perPage"
    );

    foreach ($params as $key => $value) {
        $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
    }

    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
    $stmt->execute();

    $products = $stmt->fetchAll();
}

$showForm = in_array($action, ['add', 'edit'], true);
$formProduct = $product ?? [
    'name' => '',
    'description' => '',
    'price' => '',
    'stock' => 0,
    'category' => ''
];

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $formProduct = [
        'name' => $_POST['name'] ?? '',
        'description' => $_POST['description'] ?? '',
        'price' => $_POST['price'] ?? '',
        'stock' => $_POST['stock'] ?? 0,
        'category' => $_POST['category'] ?? ''
    ];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INS3064 Week 10 - Product Management</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
            color: #1e293b;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .secondary {
            background: #64748b;
        }

        .danger {
            background: #dc2626;
        }

        .success {
            color: #166534;
            background: #dcfce7;
            padding: 12px;
        }

        .error {
            color: #991b1b;
            background: #fee2e2;
            padding: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border-bottom: 1px solid #e2e8f0;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #eaf0f8;
        }

        form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
        }

        .search-form {
            display: flex;
            gap: 8px;
            max-width: 550px;
            margin-top: 20px;
        }

        .search-form input {
            flex: 1;
        }

        .pagination {
            display: flex;
            gap: 8px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .pagination a {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            text-decoration: none;
            color: #2563eb;
            border-radius: 4px;
        }

        .pagination .current {
            background: #2563eb;
            color: white;
        }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .actions a {
            text-decoration: none;
            color: #2563eb;
        }

        @media (max-width: 700px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 15px;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top">
        <div>
            <h1>Product Management</h1>
            <p>INS3064 Week 10 - PHP with MySQL</p>
        </div>

        <a class="button" href="session10_exercise.php?action=add">
            Add New Product
        </a>
    </div>

    <?php if ($success): ?>
        <p class="success"><?php echo escape($success); ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error"><?php echo escape($error); ?></p>
    <?php endif; ?>

    <?php if ($action === 'list'): ?>

        <form class="search-form" method="GET">
            <input
                type="text"
                name="search"
                placeholder="Search products by name..."
                value="<?php echo escape($search); ?>"
            >

            <button class="button" type="submit">Search</button>

            <a class="button secondary" href="session10_exercise.php">
                Clear
            </a>
        </form>

        <p>
            Showing
            <?php echo $total > 0 ? $offset + 1 : 0; ?>
            –
            <?php echo min($offset + $perPage, $total); ?>
            of <?php echo $total; ?> products
        </p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="6">No products found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $item): ?>
                        <tr>
                            <td><?php echo escape($item['id']); ?></td>
                            <td><?php echo escape($item['name']); ?></td>
                            <td>
                                $<?php echo number_format((float)$item['price'], 2); ?>
                            </td>
                            <td><?php echo escape($item['stock']); ?></td>
                            <td><?php echo escape($item['category']); ?></td>
                            <td>
                                <div class="actions">
                                    <a href="?action=edit&id=<?php echo escape($item['id']); ?>">
                                        Edit
                                    </a>

                                    <a href="?action=delete&id=<?php echo escape($item['id']); ?>">
                                        Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <div class="pagination">

                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">
                        Previous
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a
                        class="<?php echo $i === $page ? 'current' : ''; ?>"
                        href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"
                    >
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">
                        Next
                    </a>
                <?php endif; ?>

            </div>
        <?php endif; ?>

    <?php elseif ($showForm): ?>

        <h2><?php echo $action === 'add' ? 'Add Product' : 'Edit Product'; ?></h2>

        <?php if ($action === 'edit' && empty($product)): ?>
            <p>Product not found.</p>
        <?php else: ?>

            <form method="POST">
                <label>Product Name</label>
                <input
                    type="text"
                    name="name"
                    required
                    value="<?php echo escape($formProduct['name']); ?>"
                >

                <label>Description</label>
                <textarea name="description"><?php echo escape($formProduct['description']); ?></textarea>

                <label>Price</label>
                <input
                    type="number"
                    name="price"
                    min="0.01"
                    step="0.01"
                    required
                    value="<?php echo escape($formProduct['price']); ?>"
                >

                <label>Stock</label>
                <input
                    type="number"
                    name="stock"
                    min="0"
                    step="1"
                    required
                    value="<?php echo escape($formProduct['stock']); ?>"
                >

                <label>Category</label>
                <select name="category" required>
                    <option value="">Select category</option>

                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?php echo escape($category); ?>"
                            <?php echo $formProduct['category'] === $category ? 'selected' : ''; ?>
                        >
                            <?php echo escape($category); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button class="button" type="submit">
                    <?php echo $action === 'add' ? 'Add Product' : 'Save Changes'; ?>
                </button>

                <a class="button secondary" href="session10_exercise.php">
                    Cancel
                </a>
            </form>

        <?php endif; ?>

    <?php elseif ($action === 'delete'): ?>

        <h2>Confirm Delete</h2>

        <?php if (!empty($product)): ?>

            <p>
                Are you sure you want to delete
                <strong><?php echo escape($product['name']); ?></strong>?
            </p>

            <form method="POST">
                <input type="hidden" name="id" value="<?php echo escape($product['id']); ?>">

                <button
                    class="button danger"
                    type="submit"
                    onclick="return confirm('Are you sure you want to delete this product?')"
                >
                    Confirm Delete
                </button>

                <a class="button secondary" href="session10_exercise.php">
                    Cancel
                </a>
            </form>

        <?php endif; ?>

    <?php else: ?>

        <p>Invalid action.</p>
        <a class="button" href="session10_exercise.php">Back to Products</a>

    <?php endif; ?>

</div>

</body>
</html>
