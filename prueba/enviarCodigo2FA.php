<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function enviarCodigo2FA($email, $codigo) {
    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor
        $mail->isSMTP();
        $mail->Host = 'mail.smtp2go.com';  // Servidor SMTP de SMTP2GO
        $mail->SMTPAuth = true;
        $mail->Username = 'tu_usuario_smtp2go';  // Tu usuario SMTP2GO
        $mail->Password = 'tu_contraseña_smtp2go';  // Tu contraseña SMTP2GO
        $mail->SMTPSecure = 'tls';
        $mail->Port = 2525;  // Puerto SMTP2GO (puedes usar 2525, 587 o 25)

        // Destinatarios
        $mail->setFrom('tu_correo@tudominio.com', 'Tu Nombre');
        $mail->addAddress($email);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = 'Tu código de autenticación';
        $mail->Body    = 'Tu código de autenticación es: ' . $codigo;

        $mail->send();
        echo 'El mensaje ha sido enviado';
    } catch (Exception $e) {
        echo "El mensaje no se pudo enviar. Error de Mailer: {$mail->ErrorInfo}";
    }
}
?>
