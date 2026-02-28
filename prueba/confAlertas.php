<?php
// Iniciar la sesión
session_start();
if (!isset($_SESSION['autenticado'])) {
    header("Location: index.php");
    exit();
}

require_once './modelo/Database.php';

$conn = Database::getConnection();

// Consultar los datos actuales
$sql = "SELECT * FROM confAlertas";
$result = $conn->query($sql);
$alertas = $result->fetch(PDO::FETCH_ASSOC);

// Procesar la actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tiempoPuerta = $_POST['tiempoPuerta'];
    $tiempoReserva = $_POST['tiempoReserva'];
    $tiempoUso = $_POST['tiempoUso'];
    $avisar = isset($_POST['avisar']) ? 1 : 0;
    $correoAviso = $_POST['correoAviso'];

    $sql = "UPDATE confAlertas SET tiempoPuerta = ?, tiempoReserva = ?, tiempoUso = ?, avisar = ?, correoAviso = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$tiempoPuerta, $tiempoReserva, $tiempoUso, $avisar, $correoAviso]);

    // Refrescar la página para ver los cambios
    header("Location: confAlertas.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración de Alertas</title>
    <link rel="stylesheet" href="./estilo/estilo.css">
</head>
<body>
<?php include 'menu.php'; ?>

<main>
    <h1>Configuración de Alertas</h1>
    <form method="POST" action="">
        <div class="input-group">
            <label for="tiempoPuerta">Tiempo Puerta (segundos):</label>
            <input type="number" id="tiempoPuerta" name="tiempoPuerta" value="<?php echo $alertas['tiempoPuerta']; ?>" required>
        </div>
        <div class="input-group">
            <label for="tiempoReserva">Tiempo Reserva (minutos):</label>
            <input type="number" id="tiempoReserva" name="tiempoReserva" value="<?php echo $alertas['tiempoReserva']; ?>" required>
        </div>
        <div class="input-group">
            <label for="tiempoUso">Tiempo Uso (minutos):</label>
            <input type="number" id="tiempoUso" name="tiempoUso" value="<?php echo $alertas['tiempoUso']; ?>" required>
        </div>
        <div class="input-group">
            <label for="avisar">¿Avisar por correo?</label>
            <input type="checkbox" id="avisar" name="avisar" <?php echo $alertas['avisar'] ? 'checked' : ''; ?>>
        </div>
        <div class="input-group">
            <label for="correoAviso">Correo de aviso:</label>
            <input type="email" id="correoAviso" name="correoAviso" value="<?php echo $alertas['correoAviso']; ?>" required>
        </div>
        <button type="submit" class="btn ancho">Actualizar Configuración</button>
    </form>
</main>

<?php include 'footer.php'; ?>
</body>
</html>
