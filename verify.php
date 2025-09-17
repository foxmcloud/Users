<?php
// verify.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Método no permitido";
    exit;
}

$secret = "6Lf188crAAAAAACnukyuypmkXIMowdBE8UD14ro6"; // reemplaza por tu secret key
$recaptcha_response = $_POST['g-recaptcha-response'] ?? '';

if (empty($recaptcha_response)) {
    echo "No se recibió respuesta de reCAPTCHA.";
    exit;
}

// Verificar con Google
$verify_url = 'https://www.google.com/recaptcha/api/siteverify';
$data = http_build_query([
    'secret' => $secret,
    'response' => $recaptcha_response,
    'remoteip' => $_SERVER['REMOTE_ADDR']
]);

$options = [
    'http' => [
        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
        'method'  => 'POST',
        'content' => $data,
        'timeout' => 10
    ]
];

$context  = stream_context_create($options);
$result = file_get_contents($verify_url, false, $context);
if ($result === false) {
    echo "Error en la verificación.";
    exit;
}

$resultJson = json_decode($result, true);

if ($resultJson['success'] === true && $resultJson['score'] !== 0) {
    // reCAPTCHA aprobado
    $nombre = htmlspecialchars($_POST['nombre'] ?? '');
    $email  = htmlspecialchars($_POST['email'] ?? '');
    // Aquí procesas el formulario (guardar en BD, enviar mail, etc.)
    echo "Verificado correctamente. Gracias, $nombre ( $email ).";
} else {
    echo "Verificación reCAPTCHA fallida. Código de error: " . implode(',', $resultJson['error-codes'] ?? []);
}
