<?php

require __DIR__ . '/core/bootstrap.php';

$page = $_GET['page'] ?? 'contacts';
$routes = [
    'contacts' => ['GET'],
    'login' => ['GET', 'POST'],
    'logout' => ['POST'],
    'create' => ['GET', 'POST'],
    'edit' => ['GET', 'POST'],
    'delete' => ['GET', 'POST'],
];

if (!is_string($page) || !isset($routes[$page])) {
    error_page(404, 'Page not found.');
}
if (!in_array($_SERVER['REQUEST_METHOD'], $routes[$page], true)) {
    header('Allow: ' . implode(', ', $routes[$page]));
    error_page(405, 'This request method is not allowed.');
}

try {
    $db = Database::connect();
    if ($page === 'login' || $page === 'logout') {
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController($db);
        if ($page === 'login') {
            $controller->login();
        } else {
            $controller->logout();
        }
    } else {
        require_once __DIR__ . '/controllers/ContactController.php';
        $controller = new ContactController($db);
        switch ($page) {
            case 'contacts': $controller->index(); break;
            case 'create': $controller->create(); break;
            case 'edit': $controller->edit(); break;
            case 'delete': $controller->delete(); break;
        }
    }
} catch (Throwable $exception) {
    // Keep database details and credentials out of the browser response.
    error_log('Contact Manager: ' . $exception->getMessage());
    error_page(500, 'The application could not complete the request. Check setup or try again later.');
}
