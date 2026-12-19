<?php

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/controllers/ProductController.php';

$router = new Router();
$controller = new ProductController();

$router->get('/', [$controller, 'index']);
$router->get('/create', [$controller, 'create']);
$router->post('/store', [$controller, 'store']);
$router->get('/edit', [$controller, 'edit']);
$router->post('/update', [$controller, 'update']);
$router->post('/delete', [$controller, 'delete']);

$router->dispatch();
