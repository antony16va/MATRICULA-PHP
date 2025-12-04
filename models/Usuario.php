<?php
class Usuario {
    private $conn;
    private $tabla = 'usuarios';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerTodos() {
        $query = "SELECT * FROM " . $this->tabla;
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

    public function autenticar($usuario, $password) {
        $query = "SELECT * FROM " . $this->tabla . " WHERE (email = ? OR username = ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $usuario, $usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function crear($datos) {
        $query = "INSERT INTO " . $this->tabla . " (username, email, password, nombre, apellido, tipo, estado) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $password_hash = password_hash($datos['password'], PASSWORD_DEFAULT);
        $estado = $datos['estado'] ?? 'activo';

        $stmt->bind_param("sssssss",
            $datos['username'],
            $datos['email'],
            $password_hash,
            $datos['nombre'],
            $datos['apellido'],
            $datos['tipo'],
            $estado
        );

        return $stmt->execute();
    }

    public function actualizar($id, $datos) {
        $query = "UPDATE " . $this->tabla . " SET username = ?, email = ?, nombre = ?, apellido = ?, tipo = ?, estado = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        $stmt->bind_param("ssssssi",
            $datos['username'],
            $datos['email'],
            $datos['nombre'],
            $datos['apellido'],
            $datos['tipo'],
            $datos['estado'],
            $id
        );

        return $stmt->execute();
    }

    public function eliminar($id) {
        $query = "DELETE FROM " . $this->tabla . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
