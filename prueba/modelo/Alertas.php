<?php
require_once 'Database.php';

function obtenerAlertas() {
    $database = new Database(); 
    $conn = $database->getConnection();

    
    $sql = "SELECT * FROM alertas WHERE resuelta = 0 ORDER BY horaAlerta DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
