<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Curso.php';

class CursoController {
    private $db;
    private $cursoModel;

    public function __construct() {
        global $mysqldb;
        $this->db = $mysqldb;
        $this->cursoModel = new Curso($this->db);
    }

    public function listar() {
        return $this->cursoModel->obtenerTodos();
    }

    public function obtener($id) {
        return $this->cursoModel->obtenerPorId($id);
    }

    public function crear($datos) {
        return $this->cursoModel->crear($datos);
    }

    public function actualizar($id, $datos) {
        return $this->cursoModel->actualizar($id, $datos);
    }

    public function eliminar($id) {
        return $this->cursoModel->eliminar($id);
    }
}
?>
