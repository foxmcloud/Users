<?php
session_start(); // activo sesion para acceder a variable Session.
$conn = new mysqli("localhost", "root", "", "usersDB");
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$domicilio = $_POST['domicilio'];
$telefono = $_POST['telefono'];
$captcha = $_POST['captcha'];
$recaptcha = $_POST['g-recaptcha-response'];

echo $recaptcha;

// 1. URL de la API a la que se va a hacer la solicitud
$api_url = "https://www.google.com/recaptcha/api/siteverify"; // Reemplaza con la URL real de la API
// Datos que se enviarán en el cuerpo de la solicitud (en formato de array de PHP)
$data_array = array(
    "secret" => "6Lf188crAAAAAACnukyuypmkXIMowdBE8UD14ro6",
    "response" => "$recaptcha"
);



// Convertir el array de PHP a una cadena JSON
$data_json = json_encode($data_array);



// Inicializar cURL
$ch = curl_init();

// Configurar las opciones de cURL
curl_setopt($ch, CURLOPT_URL, $api_url); // La URL del endpoint
curl_setopt($ch, CURLOPT_POST, 1); // Especificar el método POST
curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json); // Los datos JSON a enviar
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Para obtener la respuesta como cadena
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json', // Tipo de contenido del cuerpo
    'Content-Length: ' . strlen($data_json) // Longitud de los datos
));

// Ejecutar la solicitud y obtener la respuesta
$response = curl_exec($ch);

// Cerrar la sesión cURL
curl_close($ch);

// Decodificar la respuesta JSON de la API
$decoded_response = json_decode($response, true);

// Procesar la respuesta (ejemplo: imprimir el resultado)
if ($decoded_response) {
    echo "Respuesta recibida: ";
    print_r($decoded_response);
} else {
    echo "Error al procesar la respuesta de la API.";
}



if($_SESSION['captcha'] == $captcha){        
    $sql = "INSERT INTO clientes (nombre, apellido, email, domicilio, telefono) VALUES ('$nombre','$apellido', '$email', '$domicilio', '$telefono')";

    if ($conn->query($sql) === TRUE) {
        echo "Nuevo usuario agregado.";
    } else {
    echo "Error: " . $conn->error;
    }

} else {
    echo "Error: captcha incorrecto";
}



$conn->close();

?>
