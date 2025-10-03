<?php
require_once __DIR__ . '/../models/Cliente.php';

class ClienteController {
    private $clienteModel;

    public function __construct() {
        $this->clienteModel = new Cliente();
    }

    public function listar() {
        $clientes = $this->clienteModel->getClientes();
        require_once __DIR__ . '/../views/cliente/listar.php';
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            $this->clienteModel->addCliente($nombre, $email);
            header("Location: index.php?controller=cliente&action=listar");
        } else {
            require_once __DIR__ . '/../views/cliente/registrar.php';
        }
    }
}
?>
