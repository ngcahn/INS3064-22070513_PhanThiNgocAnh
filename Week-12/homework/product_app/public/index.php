<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/controllers/ProductController.php';
require_once __DIR__ . '/../app/controllers/CategoryController.php';

$router = new Router();

$productController = new ProductController();
$categoryController = new CategoryController();

$router->get('/', [$productController, 'index']);

$router->get('/products', [$productController, 'index']);
$router->get('/products/create', [$productController, 'create']);
$router->post('/products/store', [$productController, 'store']);
$router->get('/products/edit', [$productController, 'edit']);
$router->post('/products/update', [$productController, 'update']);
$router->post('/products/delete', [$productController, 'delete']);

$router->get('/categories', [$categoryController, 'index']);
$router->get('/categories/create', [$categoryController, 'create']);
$router->post('/categories/store', [$categoryController, 'store']);
$router->get('/categories/edit', [$categoryController, 'edit']);
$router->post('/categories/update', [$categoryController, 'update']);
$router->post('/categories/delete', [$categoryController, 'delete']);

$router->dispatch();
