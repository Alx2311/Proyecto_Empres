<?php
class Servicio {
    private $servicios = [];

    public function __construct() {
        // Datos simulados
        $this->servicios = [
            ["id" => 1, "titulo" => "Mantenimiento Preventivo", "descripcion" => "Revisión periódica de equipos industriales."],
            ["id" => 2, "titulo" => "Reparación Correctiva", "descripcion" => "Atención a fallos y reparaciones inmediatas."],
            ["id" => 3, "titulo" => "Instalación de Equipos", "descripcion" => "Montaje y configuración de maquinaria industrial."]
        ];
    }

    public function getServicios() {
        return $this->servicios;
    }

    public function getServicioById($id) {
        foreach ($this->servicios as $servicio) {
            if ($servicio["id"] == $id) {
                return $servicio;
            }
        }
        return null;
    }
}
?>
