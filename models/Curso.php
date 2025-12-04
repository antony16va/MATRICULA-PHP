<?php
class Curso {
    private $conn;
    private $tabla = 'cursos';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerTodos() {
        $query = "SELECT * FROM " . $this->tabla . " WHERE estado = 'activo' ORDER BY nombre ASC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->tabla . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function crear($datos) {
        $query = "INSERT INTO " . $this->tabla . " (codigo, nombre, descripcion, creditos, horas_semanales, docente_id, cupo_maximo, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $estado = $datos['estado'] ?? 'activo';

        $stmt->bind_param("sssiiiii",
            $datos['codigo'],
            $datos['nombre'],
            $datos['descripcion'],
            $datos['creditos'],
            $datos['horas_semanales'],
            $datos['docente_id'],
            $datos['cupo_maximo'],
            $estado
        );

        return $stmt->execute();
    }

    public function actualizar($id, $datos) {
        $query = "UPDATE " . $this->tabla . " SET codigo = ?, nombre = ?, descripcion = ?, creditos = ?, horas_semanales = ?, docente_id = ?, cupo_maximo = ?, estado = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        $stmt->bind_param("sssiiiii",
            $datos['codigo'],
            $datos['nombre'],
            $datos['descripcion'],
            $datos['creditos'],
            $datos['horas_semanales'],
            $datos['docente_id'],
            $datos['cupo_maximo'],
            $datos['estado'],
            $id
        );

        return $stmt->execute();
    }

    public function eliminar($id) {
        $query = "UPDATE " . $this->tabla . " SET estado = 'inactivo' WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function verificarCupo($id) {
        $query = "SELECT cupo_maximo, (SELECT COUNT(*) FROM matriculas WHERE curso_id = ? AND estado = 'activo') as matriculados FROM " . $this->tabla . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $id, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        return $data['matriculados'] < $data['cupo_maximo'];
    }
}
?>
