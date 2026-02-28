<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo = $_POST['codigo'];

    // Verificar el código 2FA
    if (isset($_SESSION['codigo2FA']) && $codigo == $_SESSION['codigo2FA']) {
        // Código correcto, iniciar sesión
        unset($_SESSION['codigo2FA']);
        $_SESSION['autenticado'] = true;
        header("Location: control_panel.php");
        exit();
    } else {
        echo "Código de verificación incorrecto.";
    }
}
?>
