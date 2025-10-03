<?php
class Cliente {
    private $clientes = [];

    public function __construct() {
        // Datos simulados
        $this->clientes = [
            ["id" => 1, "nombre" => "Juan Pérez", "email" => "juan@example.com"],
            ["id" => 2, "nombre" => "María López", "email" => "maria@example.com"]
        ];
    }

    public function getClientes() {
        return $this->clientes;
    }

    public function addCliente($nombre, $email) {
        $nuevo = [
            "id" => count($this->clientes) + 1,
            "nombre" => $nombre,
            "email" => $email
        ];
        $this->clientes[] = $nuevo;
    }
}
?>
