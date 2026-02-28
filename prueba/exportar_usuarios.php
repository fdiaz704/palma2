<?php
require_once './modelo/Database.php';
require_once './modelo/Usuario.php';

$usuarioObj = new Usuario();
$usuarios = $usuarioObj->obtenerTodosUsuarios(); // Función que obtiene todos los usuarios

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=usuarios.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "ID\tCorreo Electrónico\n";

foreach ($usuarios as $usuario) {
    echo "{$usuario['id']}\t{$usuario['correo']}\n";
}
?>
