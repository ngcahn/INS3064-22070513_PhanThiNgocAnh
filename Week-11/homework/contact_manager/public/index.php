
<?php

session_start();

spl_autoload_register(function ($class) {
    $directories = [
        __DIR__ . '/../app/core/',
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/controllers/'
    ];

    foreach ($directories as $directory) {
        $file = $directory . $class . '.php';

        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$router = new Router();
$controller = new ContactController();

$router->get('/', [$controller, 'index']);
$router->get('/create', [$controller, 'create']);
$router->post('/store', [$controller, 'store']);
$router->get('/edit', [$controller, 'edit']);
$router->post('/update', [$controller, 'update']);
$router->post('/delete', [$controller, 'delete']);

$route = $_GET['route'] ?? '/';

if ($route !== '/') {
    $route = '/' . trim($route, '/');
}

$router->dispatch($_SERVER['REQUEST_METHOD'], $route);
