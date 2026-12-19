<?php

require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class ProductController
{
    private ProductModel $model;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->model = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index(): void
    {
        $search = trim($_GET['search'] ?? '');
        $categoryId = (int) ($_GET['category_id'] ?? 0);
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $perPage = 10;
        $total = $this->model->countAll($search, $categoryId);
        $totalPages = max(1, (int) ceil($total / $perPage));

        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $products = $this->model->getAll(
            $search,
            $categoryId,
            $page,
            $perPage
        );

        $categories = $this->categoryModel->getAll();
        $pageTitle = 'Products';
        $view = __DIR__ . '/../views/products/index.php';

        require __DIR__ . '/../views/layout.php';
    }

    public function create(): void
    {
        $product = [
            'name' => '',
            'description' => '',
            'price' => '',
            'category_id' => ''
        ];

        $categories = $this->categoryModel->getAll();
        $errors = [];
        $pageTitle = 'Add Product';
        $view = __DIR__ . '/../views/products/form.php';

        require __DIR__ . '/../views/layout.php';
    }

    public function store(): void
    {
        $data = $_POST;
        $errors = $this->validate($data);
        $image = null;

        if (empty($errors)) {
            try {
                $image = $this->uploadImage();

                $data['image'] = $image;
                $this->model->create($data);

                $_SESSION['flash'] = 'Product created successfully.';
                header('Location: index.php?route=products');
                exit;

            } catch (Throwable $e) {
                if ($image) {
                    $this->removeImage($image);
                }

                $errors[] = $e->getMessage();
            }
        }

        $product = $data;
        $categories = $this->categoryModel->getAll();
        $pageTitle = 'Add Product';
        $view = __DIR__ . '/../views/products/form.php';

        require __DIR__ . '/../views/layout.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->model->getById($id);

        if (!$product) {
            http_response_code(404);
            exit('Product not found.');
        }

        $categories = $this->categoryModel->getAll();
        $errors = [];
        $pageTitle = 'Edit Product';
        $view = __DIR__ . '/../views/products/form.php';

        require __DIR__ . '/../views/layout.php';
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $product = $this->model->getById($id);

        if (!$product) {
            http_response_code(404);
            exit('Product not found.');
        }

        $data = $_POST;
        $errors = $this->validate($data);
        $newImage = null;

        if (empty($errors)) {
            try {
                $newImage = $this->uploadImage();
                $data['image'] = $newImage ?? $product['image'];

                $this->model->update($id, $data);

                if ($newImage && $product['image']) {
                    $this->removeImage($product['image']);
                }

                $_SESSION['flash'] = 'Product updated successfully.';
                header('Location: index.php?route=products');
                exit;

            } catch (Throwable $e) {
                if ($newImage) {
                    $this->removeImage($newImage);
                }

                $errors[] = $e->getMessage();
            }
        }

        $product = array_merge($product, $data);
        $categories = $this->categoryModel->getAll();
        $pageTitle = 'Edit Product';
        $view = __DIR__ . '/../views/products/form.php';

        require __DIR__ . '/../views/layout.php';
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $product = $this->model->getById($id);

        if ($product) {
            $this->model->delete($id);

            if ($product['image']) {
                $this->removeImage($product['image']);
            }

            $_SESSION['flash'] = 'Product deleted successfully.';
        }

        header('Location: index.php?route=products');
        exit;
    }

    private function validate(array $data): array
    {
        $errors = [];

        if (trim($data['name'] ?? '') === '') {
            $errors[] = 'Product name is required.';
        }

        if (
            !isset($data['price']) ||
            !is_numeric($data['price']) ||
            (float) $data['price'] < 0
        ) {
            $errors[] = 'Price must be a valid non-negative number.';
        }

        $categoryId = (int) ($data['category_id'] ?? 0);

        if ($categoryId > 0 && !$this->categoryModel->getById($categoryId)) {
            $errors[] = 'Please select a valid category.';
        }

        return $errors;
    }

    private function uploadImage(): ?string
    {
        if (
            !isset($_FILES['image']) ||
            $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed.');
        }

        if ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            throw new RuntimeException('Image must not exceed 2 MB.');
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['image']['tmp_name']);

        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Invalid image format.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $directory = __DIR__ . '/../../public/uploads/';

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        if (!move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $directory . $filename
        )) {
            throw new RuntimeException('Unable to save image.');
        }

        return $filename;
    }

    private function removeImage(string $filename): void
    {
        $path = __DIR__ . '/../../public/uploads/' . basename($filename);

        if (is_file($path)) {
            unlink($path);
        }
    }
}
