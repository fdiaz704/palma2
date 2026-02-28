<?php
require_once 'Database.php';

class Aparcabicis {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        if ($this->conn === null) {
            die("Error al conectar a la base de datos.");
        }
    }

    public function obtenerAparcabicis($id) {
        $sql = "SELECT * FROM APARCABICIS WHERE apbi_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación de la consulta: " . $this->conn->error);
        }
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$result) {
            die("Error al obtener los datos del aparcabicis: " . $stmt->errorInfo()[2]);
        }
        return $result;
    }

    public function actualizarLuces($id, $Ileds, $Fleds) {
        $sql = "UPDATE APARCABICIS SET Ileds = ?, Fleds = ? WHERE apbi_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación de la consulta: " . $this->conn->error);
        }
        $stmt->bindParam(1, $Ileds);
        $stmt->bindParam(2, $Fleds);
        $stmt->bindParam(3, $id, PDO::PARAM_INT);
        if (!$stmt->execute()) {
            die("Error en la ejecución de la consulta: " . $stmt->errorInfo()[2]);
        }
        return true;
    }

    public function actualizarDatos($id, $Ileds, $Fleds, $description, $address) {
        $query = "UPDATE APARCABICIS 
                  SET Ileds = :Ileds, Fleds = :Fleds, apbi_description = :description, apbi_address = :address 
                  WHERE apbi_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':Ileds', $Ileds);
        $stmt->bindParam(':Fleds', $Fleds);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
}
?>
