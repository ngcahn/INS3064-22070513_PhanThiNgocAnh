<?php

require_once __DIR__ . '/../models/CategoryModel.php';

class CategoryController
{
    private CategoryModel $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    public function index(): void
    {
        $categories = $this->model->getAll();
        $pageTitle = 'Categories';
        $view = __DIR__ . '/../views/categories/index.php';

        require __DIR__ . '/../views/layout.php';
    }

    public function create(): void
    {
        $category = ['name' => '', 'description' => ''];
        $errors = [];
        $pageTitle = 'Add Category';
        $view = __DIR__ . '/../views/categories/form.php';

        require __DIR__ . '/../views/layout.php';
    }

    public function store(): void
    {
        $data = $_POST;
        $name = trim($data['name'] ?? '');

        if ($name === '') {
            $category = $data;
            $errors = ['Category name is required.'];
            $pageTitle = 'Add Category';
            $view = __DIR__ . '/../views/categories/form.php';
            require __DIR__ . '/../views/layout.php';
            return;
        }

        try {
            $this->model->create($data);
            $_SESSION['flash'] = 'Category created successfully.';
            header('Location: index.php?route=categories');
            exit;
        } catch (PDOException $e) {
            $category = $data;
            $errors = ['Category name may already exist.'];
            $pageTitle = 'Add Category';
            $view = __DIR__ . '/../views/categories/form.php';
            require __DIR__ . '/../views/layout.php';
        }
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $category = $this->model->getById($id);

        if (!$category) {
            http_response_code(404);
            exit('Category not found.');
        }

        $errors = [];
        $pageTitle = 'Edit Category';
        $view = __DIR__ . '/../views/categories/form.php';

        require __DIR__ . '/../views/layout.php';
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $data = $_POST;

        if (trim($data['name'] ?? '') === '') {
            $category = $data;
            $errors = ['Category name is required.'];
            $pageTitle = 'Edit Category';
            $view = __DIR__ . '/../views/categories/form.php';
            require __DIR__ . '/../views/layout.php';
            return;
        }

        try {
            $this->model->update($id, $data);
            $_SESSION['flash'] = 'Category updated successfully.';
            header('Location: index.php?route=categories');
            exit;
        } catch (PDOException $e) {
            $category = $data;
            $errors = ['Unable to update category.'];
            $pageTitle = 'Edit Category';
            $view = __DIR__ . '/../views/categories/form.php';
            require __DIR__ . '/../views/layout.php';
        }
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->model->delete($id);
            $_SESSION['flash'] = 'Category deleted successfully.';
        }

        header('Location: index.php?route=categories');
        exit;
    }
}
