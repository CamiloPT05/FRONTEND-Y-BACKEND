<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $email   = $_POST['email'];
    $clave   = $_POST['clave'];
    $clave2  = $_POST['clave2'];

    if ($clave === $clave2) {
        $claveHash = password_hash($clave, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (Nombre, Email, Clave) VALUES ('$usuario', '$email', '$claveHash')";
        if ($conn->query($sql) === TRUE) {
            echo "✅ Registro exitoso, ya puedes iniciar sesión.";
        } else {
            echo "❌ Error: " . $conn->error;
        }
    } else {
        echo "⚠️ Las contraseñas no coinciden.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CREAR CUENTA</title>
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
        <h2>CREAR CUENTA</h2>
        <form action="" method="POST">
            <label for="usuario">NOMBRE DE USUARIO</label>
            <input type="text" id="usuario" name="usuario" placeholder="Elige un nombre de usuario" required>

            <label for="email">EMAIL</label>
            <input type="email" id="email" name="email" placeholder="Ingresa tu correo" required>

            <label for="clave">CONTRASEÑA</label>
            <input type="password" id="clave" name="clave" placeholder="Crea tu contraseña" required>

            <label for="clave2">CONFIRMA TU CONTRASEÑA</label>
            <input type="password" id="clave2" name="clave2" placeholder="Confirma tu contraseña" required>

            <button type="submit">REGISTRAR CUENTA</button>
        </form>

        <a href="index.php">DE VUELTA AL INICIO</a>
    </div>
</body>
</html>
