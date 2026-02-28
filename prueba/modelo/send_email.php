<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function enviarCodigo2FA($email, $codigo2FA) {
    $mail = new PHPMailer(true);
    try {
        // Configuración del servidor
        $mail->isSMTP();
        $mail->Host = 'smtp.buzondecorreo.com'; 
        $mail->SMTPAuth = true;
        $mail->Username = 'nacho@r3recymed.com'; 
        $mail->Password = '_W@p%1y5ce';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Configuración del correo
        $mail->CharSet = 'UTF-8'; 
        $mail->setFrom('nacho@r3recymed.com', 'R3recymed');
        
        
        //var_dump($email); 

        // Agregar destinatario
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Notificación Aparcabicis Alcorcón';
        $mail->Body    = '' . $codigo2FA;

        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Error al enviar el correo: {$mail->ErrorInfo}";
        return false;
    }
}

function enviarAlerta($correoDestinatario, $tipoAlerta, $descripcion, $horaAlerta) {
    $mail = new PHPMailer(true);
    try {
        // Configuración del servidor SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.buzondecorreo.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'nacho@r3recymed.com';
        $mail->Password = '_W@p%1y5ce';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Configuración del correo
        $mail->CharSet = 'UTF-8';
        $mail->setFrom('nacho@r3recymed.com', 'R3recymed');
        $mail->addAddress($correoDestinatario);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = "Nueva Alerta: {$tipoAlerta}";
        $mail->Body    = "<h3>Se ha detectado una nueva alerta</h3>
                          <p><strong>Tipo de Alerta:</strong> {$tipoAlerta}</p>
                          <p><strong>Descripción:</strong> {$descripcion}</p>
                          <p><strong>Fecha y Hora:</strong> {$horaAlerta}</p>";

        $mail->send();
        echo "Correo de alerta enviado con éxito a {$correoDestinatario}.<br>";
        return true;
    } catch (Exception $e) {
        echo "Error al enviar el correo: {$mail->ErrorInfo}";
        return false;
    }
}
?>
