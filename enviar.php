
<?php

$nombre = htmlspecialchars($_POST["nombre"]);
$apellido = htmlspecialchars($_POST["apellido"]);
$email = htmlspecialchars($_POST["email"]);
$mensaje = htmlspecialchars($_POST["mensaje"]);

$destino = "info@grupoboto.com.ar";

$asunto = "Nuevo contacto desde Grupo Boto";

$cuerpo = "

Nombre: $nombre $apellido

Email: $email

Mensaje:

$mensaje

";

$headers = "From: info@grupoboto.com.ar\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if(mail($destino,$asunto,$cuerpo,$headers)){

header("Location: index.html?enviado=ok#contacto");
exit();

}else{

header("Location: error.html");
exit();

}

?>