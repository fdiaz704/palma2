<?php

require_once './modelo/Database.php';
require_once './modelo/send_email.php';

$conn = Database::getConnection();

// Obtener el correo de aviso de la configuración de alertas
$queryConf = "SELECT correoAviso FROM confAlertas WHERE avisar = 1 LIMIT 1";
$stmtConf = $conn->query($queryConf);
$configuracion = $stmtConf->fetch(PDO::FETCH_ASSOC);

if ($configuracion) {
    $correoAviso = $configuracion['correoAviso'];

    // Obtener alertas no resueltas y no enviadas
    $queryAlertas = "SELECT * FROM alertas WHERE resuelta = 0 AND enviada = 0";
    $stmtAlertas = $conn->query($queryAlertas);
    $alertas = $stmtAlertas->fetchAll(PDO::FETCH_ASSOC);

    // Verificar si hay alertas
    if (count($alertas) > 0) {
        foreach ($alertas as $alerta) {
            $idAlerta = $alerta['idAlerta'];
            $tipoAlerta = $alerta['tipoAlerta'];
            $descripcion = $alerta['descripcionAlerta'];
            $IdAparcabicis = $alerta['IdAparcabicis'];
            $IdLocker = $alerta['IdLocker'];
            $horaAlerta = $alerta['horaAlerta'];

            // Contenido del correo
            $contenidoCorreo = "<h2>Alerta Detectada</h2>";
            $contenidoCorreo .= "<p><strong>Tipo de Alerta:</strong> {$tipoAlerta}</p>";
            $contenidoCorreo .= "<p><strong>Descripción:</strong> {$descripcion}</p>";
            $contenidoCorreo .= "<p><strong>Aparcabicis ID:</strong> {$IdAparcabicis}</p>";
            $contenidoCorreo .= "<p><strong>Locker ID:</strong> {$IdLocker}</p>";
            $contenidoCorreo .= "<p><strong>Hora de la Alerta:</strong> {$horaAlerta}</p>";

            // Enviar correo de notificación
            if (enviarCodigo2FA($correoAviso, $contenidoCorreo)) {
                echo "Correo enviado con éxito a {$correoAviso} para la alerta ID: {$idAlerta}.\n";

                // Actualizar la alerta como enviada
                $updateQuery = "UPDATE alertas SET enviada = 1 WHERE idAlerta = :idAlerta";
                $stmtUpdate = $conn->prepare($updateQuery);
                
                // Mensaje de depuración para verificar el valor de idAlerta
                echo "Actualizando la alerta ID: {$idAlerta} como enviada...\n";

                $stmtUpdate->bindParam(':idAlerta', $idAlerta, PDO::PARAM_INT);
                $success = $stmtUpdate->execute();

                // Comprobar si la consulta se ejecutó correctamente
                if ($success) {
                    echo "Alerta ID: {$idAlerta} marcada como enviada con éxito.\n";
                } else {
                    $errorInfo = $stmtUpdate->errorInfo();
                    echo "Error al actualizar la alerta ID: {$idAlerta}. Error: " . implode(', ', $errorInfo) . "\n";
                }
            } else {
                echo "Error al enviar el correo para la alerta ID: {$idAlerta}.\n";
            }
        }
    } else {
        echo "No hay alertas no resueltas o ya enviadas en este momento.\n";
    }
} else {
    echo "No se encontró una configuración de alerta activa en la base de datos.\n";
}
?>
