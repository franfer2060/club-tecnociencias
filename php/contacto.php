<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.html');
    exit;
}

function clean_input(string $value): string
{
    return trim(filter_var($value, FILTER_SANITIZE_SPECIAL_CHARS));
}

$name = clean_input($_POST['name'] ?? '');
$mail = filter_var(trim($_POST['mail'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone = clean_input($_POST['phone'] ?? '');
$service = clean_input($_POST['service'] ?? 'Información general');
$message = clean_input($_POST['message'] ?? '');

if ($name === '' || $mail === false || $phone === '' || $message === '') {
    header('Location: ../index.html?status=invalid#contacto');
    exit;
}

$to = 'clubdttumaco@gmail.com';
$subject = 'Nuevo mensaje desde la web - Club de Tecnociencias';
$body = "Has recibido un nuevo mensaje desde el formulario web:\n\n";
$body .= "Nombre: {$name}\n";
$body .= "Correo: {$mail}\n";
$body .= "Teléfono: {$phone}\n";
$body .= "Servicio de interés: {$service}\n\n";
$body .= "Mensaje:\n{$message}\n\n";
$body .= 'Fecha de envío: ' . date('d/m/Y H:i:s');

$headers = [];
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-Type: text/plain; charset=UTF-8';
$headers[] = 'From: Club de Tecnociencias <no-reply@clubtecnociencias.local>';
$headers[] = 'Reply-To: ' . $mail;
$headers[] = 'X-Mailer: PHP/' . phpversion();

$sent = @mail($to, $subject, $body, implode("\r\n", $headers));

if ($sent) {
    header('Location: ../index.html?status=ok#contacto');
    exit;
}

header('Location: ../index.html?status=error#contacto');
exit;
