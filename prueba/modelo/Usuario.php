<?php
require_once 'Database.php';

class Usuario {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    

    public function obtenerUsuario($id) {
        $sql = "SELECT * FROM usuarios_bici WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarUsuario($id, $correo, $contrasena) {
        $contrasenaHash = password_hash($contrasena, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios_bici SET correo = ?, contrasena = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(1, $correo);
        $stmt->bindParam(2, $contrasenaHash);
        $stmt->bindParam(3, $id);
        return $stmt->execute();
    }

    public function eliminarUsuario($id) {
        $sql = "DELETE FROM usuarios_bici WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(1, $id);
        return $stmt->execute();
    }

    public function crearUsuario($correo, $contrasena) {
        $contrasenaHash = password_hash($contrasena, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios_bici (correo, contrasena) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(1, $correo);
        $stmt->bindParam(2, $contrasenaHash);
        return $stmt->execute();
    }
    
    public function obtenerUsuarios($limit, $offset) {
        $sql = "SELECT * FROM usuarios_bici LIMIT ? OFFSET ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(1, $limit, PDO::PARAM_INT);
        $stmt->bindParam(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function contarUsuarios() {
        $sql = "SELECT COUNT(*) as total FROM usuarios_bici";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    
    public function buscarUsuarios($search, $limit, $offset) {
        $sql = "SELECT * FROM usuarios_bici WHERE correo LIKE ? LIMIT ? OFFSET ?";
        $stmt = $this->conn->prepare($sql);
        $search = "%$search%";
        $stmt->bindParam(1, $search);
        $stmt->bindParam(2, $limit, PDO::PARAM_INT);
        $stmt->bindParam(3, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function contarUsuariosBusqueda($search) {
        $sql = "SELECT COUNT(*) as total FROM usuarios_bici WHERE correo LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $search = "%$search%";
        $stmt->bindParam(1, $search);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function obtenerTodosUsuarios() {
        $conn = Database::getConnection();
        $query = "SELECT id, correo FROM usuarios_bici";
        $stmt = $conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
}
?>
