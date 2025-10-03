<?php
// Router sencillo
$controllerName = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'index';

switch ($controllerName) {
    case 'cliente':
        require_once __DIR__ . '/../app/controllers/ClienteController.php';
        $controller = new ClienteController();
        break;
    case 'servicio':
        require_once __DIR__ . '/../app/controllers/ServicioController.php';
        $controller = new ServicioController();
        break;
    default:
        require_once __DIR__ . '/../app/controllers/HomeController.php';
        $controller = new HomeController();
        break;
}

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    echo "Acción no encontrada.";
}
?>
