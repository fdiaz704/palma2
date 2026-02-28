<?php
session_start();
require_once 'modelo/Database.php';
require_once 'modelo/send_email.php'; // Incluir la función de envío de correos

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Conectar a la base de datos
    $database = new Database();
    $db = $database->getConnection();

    // Verificar el usuario y la contraseña
    $query = "SELECT * FROM usuarios WHERE usuario = :username";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Depuración: Verificar los datos recuperados
    var_dump($usuario);

    if ($usuario) {
        if (password_verify($password, $usuario['contrasena'])) {
            // Generar código 2FA
            $codigo2FA = rand(100000, 999999);
            $_SESSION['codigo2FA'] = $codigo2FA;
            $_SESSION['username'] = $username;

            // Verificar correo electrónico
            $email = $usuario['usuario']; // Usar el campo usuario como correo electrónico
            var_dump($email); // Agregar esta línea para depuración
            
            // Enviar el código 2FA al correo electrónico del usuario
            if (enviarCodigo2FA($email, $codigo2FA)) {
                // Redirigir a la página de verificación del código 2FA
                header("Location: verificar.php");
                exit();
            } else {
                echo "Error al enviar el correo electrónico.";
            }
        } else {
            echo "Contraseña incorrecta.";
        }
    } else {
        echo "Usuario no encontrado.";
    }
}
?>
