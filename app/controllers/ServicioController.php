<?php
require_once __DIR__ . '/../models/Servicio.php';

class ServicioController {
    private $servicioModel;

    public function __construct() {
        $this->servicioModel = new Servicio();
    }

    public function listar() {
        $servicios = $this->servicioModel->getServicios();
        require_once __DIR__ . '/../views/servicio/listar.php';
    }

    public function detalle() {
        $id = $_GET['id'] ?? 0;
        $servicio = $this->servicioModel->getServicioById($id);
        require_once __DIR__ . '/../views/servicio/detalle.php';
    }
}
?>
