<h2>Agregar Nuevo Usuario</h2>
<form method="POST" action="">
    Nombre: <input type="text" name="nombre" required><br><br>
    Email: <input type="text" name="email" required><br><br>
    <input type="submit" name="guardar" value="Agregar">
</form>

<?php
include("conexion.php");

if (isset($_POST['guardar'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $sql = "INSERT INTO usuarios (nombre, email) VALUES ('$nombre', '$email')";
    if ($conn->query($sql)) {
        header("Location: panel.php");
    } else {
        echo "Error al insertar: " . $conn->error;
    }
}
?>
