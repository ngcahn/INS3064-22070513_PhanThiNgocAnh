<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/core/Auth.php';

require_once __DIR__ . '/../app/controllers/ProductController.php';
require_once __DIR__ . '/../app/controllers/CategoryController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/UserController.php';

$router = new Router();

$productController = new ProductController();
$categoryController = new CategoryController();
$authController = new AuthController();
$userController = new UserController();

// Authentication routes
$router->get('/login', [$authController, 'login']);
$router->post('/login', [$authController, 'login']);

$router->get('/register', [$authController, 'register']);
$router->post('/register', [$authController, 'register']);

$router->post('/logout', [$authController, 'logout']);

// User routes
$router->get('/profile', [$userController, 'profile']);
$router->post('/profile', [$userController, 'profile']);

$router->get('/password', [$userController, 'changePassword']);
$router->post('/password', [$userController, 'changePassword']);

// Product routes
$router->get('/', [$productController, 'index']);
$router->get('/products', [$productController, 'index']);
$router->get('/products/create', [$productController, 'create']);
$router->post('/products/store', [$productController, 'store']);
$router->get('/products/edit', [$productController, 'edit']);
$router->post('/products/update', [$productController, 'update']);
$router->post('/products/delete', [$productController, 'delete']);

// Category routes
$router->get('/categories', [$categoryController, 'index']);
$router->get('/categories/create', [$categoryController, 'create']);
$router->post('/categories/store', [$categoryController, 'store']);
$router->get('/categories/edit', [$categoryController, 'edit']);
$router->post('/categories/update', [$categoryController, 'update']);
$router->post('/categories/delete', [$categoryController, 'delete']);

// Protect all routes except login and registration
$currentRoute = trim($_GET['route'] ?? '/', '/');

$publicRoutes = ['login', 'register'];

if (!Auth::check() && !in_array($currentRoute, $publicRoutes, true)) {
    header('Location: index.php?route=login');
    exit;
}

if (
    Auth::check() &&
    in_array($currentRoute, $publicRoutes, true)
) {
    header('Location: index.php?route=products');
    exit;
}

$router->dispatch();
