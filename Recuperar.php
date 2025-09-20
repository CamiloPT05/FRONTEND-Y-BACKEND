<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $sql = "SELECT * FROM usuarios WHERE Email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "📩 Hemos enviado un link de recuperación a tu correo (simulado).";
    } else {
        echo "❌ No existe una cuenta registrada con ese correo.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>RECUPERAR ACCESO</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
     <div class="form-container">
        <div class="logo">
            <video autoplay muted loop>
                <source src="video/logo.mp4" type="video/mp4">
                Tu navegador no soporta video.
            </video>
        </div>
        <h2>RECUPERA TU CUENTA</h2>
        <form action="" method="POST">
            <label for="email">REGISTRAR EMAIL</label>
            <input type="email" id="email" name="email" placeholder="Ingresa tu correo" required>

            <button type="submit">ENVIAR LINK DE RECUPERACIÓN</button>
        </form>

        <a href="index.php">DE VUELTA AL INICIO</a>
        <a href="Register.php">CREAR CUENTA</a>
    </div>
</body>
</html>
