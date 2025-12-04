<?php
class Matricula {
    private $conn;
    private $tabla = 'matriculas';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerTodos() {
        $query = "SELECT m.*, u.nombre as estudiante_nombre, u.apellido as estudiante_apellido, c.nombre as curso_nombre, c.codigo as curso_codigo
                  FROM " . $this->tabla . " m
                  INNER JOIN usuarios u ON m.estudiante_id = u.id
                  INNER JOIN cursos c ON m.curso_id = c.id
                  ORDER BY m.fecha_matricula DESC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerPorId($id) {
        $query = "SELECT m.*, u.nombre as estudiante_nombre, u.apellido as estudiante_apellido, c.nombre as curso_nombre, c.codigo as curso_codigo
                  FROM " . $this->tabla . " m
                  INNER JOIN usuarios u ON m.estudiante_id = u.id
                  INNER JOIN cursos c ON m.curso_id = c.id
                  WHERE m.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function obtenerPorEstudiante($estudiante_id) {
        $query = "SELECT m.*, c.nombre as curso_nombre, c.codigo as curso_codigo, c.creditos, c.horas_semanales
                  FROM " . $this->tabla . " m
                  INNER JOIN cursos c ON m.curso_id = c.id
                  WHERE m.estudiante_id = ? AND m.estado = 'activo'
                  ORDER BY m.fecha_matricula DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $estudiante_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerPorCurso($curso_id) {
        $query = "SELECT m.*, u.nombre as estudiante_nombre, u.apellido as estudiante_apellido, u.email as estudiante_email
                  FROM " . $this->tabla . " m
                  INNER JOIN usuarios u ON m.estudiante_id = u.id
                  WHERE m.curso_id = ? AND m.estado = 'activo'
                  ORDER BY u.apellido, u.nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $curso_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function crear($datos) {
        $query = "INSERT INTO " . $this->tabla . " (estudiante_id, curso_id, fecha_matricula, estado) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        $stmt->bind_param("iiss",
            $datos['estudiante_id'],
            $datos['curso_id'],
            $datos['fecha_matricula'],
            $datos['estado']
        );

        return $stmt->execute();
    }

    public function actualizar($id, $datos) {
        $query = "UPDATE " . $this->tabla . " SET estado = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        $stmt->bind_param("si",
            $datos['estado'],
            $id
        );

        return $stmt->execute();
    }

    public function verificarMatriculaDuplicada($estudiante_id, $curso_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->tabla . " WHERE estudiante_id = ? AND curso_id = ? AND estado = 'activo'";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $estudiante_id, $curso_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        return $data['total'] > 0;
    }
}
?>
