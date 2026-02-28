<?php
require_once 'modelo/Usuario.php';
require_once 'modelo/Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $dni = $_POST['dni'];
    $calle = $_POST['calle'];
    $portal = $_POST['portal'];
    $puerta = $_POST['puerta'];
    $codigoPostal = $_POST['codigo_postal'];
    $ciudad = $_POST['ciudad'];
    $provincia = $_POST['provincia'];
    $telefono = $_POST['telefono'];
    $contrasena = $_POST['contrasena'];

    // Validar el DNI
    if (!Usuario::validarDNI($dni)) {
        echo "DNI inválido.";
        exit();
    }

    // Crear una instancia de Usuario
    $usuario = new Usuario($email, $nombre, $apellidos, $dni, $calle, $portal, $puerta, $codigoPostal, $ciudad, $provincia, $telefono);

    // Conectar a la base de datos
    $database = new Database();
    $db = $database->getConnection();

    // Codificar la contraseña
    $hashedPassword = password_hash($contrasena, PASSWORD_BCRYPT);

    // Insertar usuario en la base de datos
    $query = "INSERT INTO usuarios (email, nombre, apellidos, dni, calle, portal, puerta, codigo_postal, ciudad, provincia, telefono, contrasena) VALUES (:email, :nombre, :apellidos, :dni, :calle, :portal, :puerta, :codigo_postal, :ciudad, :provincia, :telefono, :contrasena)";
    $stmt = $db->prepare($query);

    // Vincular parámetros
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':apellidos', $apellidos);
    $stmt->bindParam(':dni', $dni);
    $stmt->bindParam(':calle', $calle);
    $stmt->bindParam(':portal', $portal);
    $stmt->bindParam(':puerta', $puerta);
    $stmt->bindParam(':codigo_postal', $codigoPostal);
    $stmt->bindParam(':ciudad', $ciudad);
    $stmt->bindParam(':provincia', $provincia);
    $stmt->bindParam(':telefono', $telefono);
    $stmt->bindParam(':contrasena', $hashedPassword);

    if ($stmt->execute()) {
        echo "Registro exitoso.";
    } else {
        echo "Error al registrar.";
    }
}
?>
