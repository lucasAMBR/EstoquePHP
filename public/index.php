<?php
require_once __DIR__ . '/../app/core/bootstrap.php';

use App\core\Database;
use App\controllers\ProductController;

$db = new Database($config['db']);
$controller = new ProductController($db);

$route = $_GET['route'] ?? 'products.index';

$route = str_replace('/', '.', $route);
$parts = explode('.', $route);
$resource = $parts[0] ?? 'products';
$action = $parts[1] ?? 'index';

if ($resource === 'products') {
    if ($action === 'index') $controller->index();
    elseif ($action === 'create') $controller->create();
    elseif ($action === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') $controller->store();
    elseif ($action === 'edit') $controller->edit((int)($_GET['id'] ?? 0));
    elseif ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') $controller->update();
    elseif ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') $controller->delete();
    else http_response_code(404);
} else {
    http_response_code(404);
    echo "404 Not Found";
}
