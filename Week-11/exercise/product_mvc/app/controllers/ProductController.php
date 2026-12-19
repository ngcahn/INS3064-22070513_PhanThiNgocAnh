<?php

require_once __DIR__ . '/../models/ProductModel.php';

class ProductController
{
    private ProductModel $model;

    public function __construct()
    {
        $this->model = new ProductModel();
    }

    public function index(): void
    {
        $products = $this->model->getAll();
        require __DIR__ . '/../views/products/index.php';
    }

    public function create(): void
    {
        $errors = [];
        require __DIR__ . '/../views/products/create.php';
    }

    public function store(): void
    {
        $data = $_POST;
        $errors = $this->model->validate($data);

        if (empty($errors)) {
            $this->model->create($data);
            header('Location: index.php');
            exit;
        }

        require __DIR__ . '/../views/products/create.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->model->getById($id);

        if (!$product) {
            http_response_code(404);
            exit('Product not found.');
        }

        $errors = [];
        require __DIR__ . '/../views/products/edit.php';
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $data = $_POST;
        $errors = $this->model->validate($data);

        if (empty($errors)) {
            $this->model->update($id, $data);
            header('Location: index.php');
            exit;
        }

        $product = $this->model->getById($id);
        require __DIR__ . '/../views/products/edit.php';
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->model->delete($id);
        }

        header('Location: index.php');
        exit;
    }
}
