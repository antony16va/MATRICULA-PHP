<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Matricula.php';

class MatriculaController {
    private $db;
    private $matriculaModel;

    public function __construct() {
        global $mysqldb;
        $this->db = $mysqldb;
        $this->matriculaModel = new Matricula($this->db);
    }

    public function matricular($estudiante_id, $curso_id) {
        $datos = [
            'estudiante_id' => $estudiante_id,
            'curso_id' => $curso_id,
            'fecha_matricula' => date('Y-m-d'),
            'estado' => 'activo'
        ];

        return $this->matriculaModel->crear($datos);
    }

    public function obtenerMatriculasPorEstudiante($estudiante_id) {
        return $this->matriculaModel->obtenerPorEstudiante($estudiante_id);
    }

    public function obtenerMatriculasPorCurso($curso_id) {
        return $this->matriculaModel->obtenerPorCurso($curso_id);
    }

    public function cancelarMatricula($id) {
        return $this->matriculaModel->actualizar($id, ['estado' => 'cancelado']);
    }
}
?>
