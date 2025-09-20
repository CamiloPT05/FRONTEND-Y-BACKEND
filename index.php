<?php
session_start();
include 'conexion.php';

$esAdmin = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    $sql = "SELECT * FROM usuarios WHERE Nombre='$usuario'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($clave, $row['Clave'])) {
            $_SESSION['usuario'] = $row['Nombre'];
            if ($row['Nombre'] === "admin") {
                $esAdmin = true;
            }
        } else {
            echo "❌ Contraseña incorrecta.";
        }
    } else {
        echo "❌ Usuario no encontrado.";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

if (isset($_POST['eliminar']) && isset($_SESSION['usuario']) && $_SESSION['usuario'] === "admin") {
    $id = $_POST['eliminar'];
    $conn->query("DELETE FROM usuarios WHERE Id=$id");
    header("Location: index.php");
    exit();
}

if (isset($_POST['editar']) && isset($_SESSION['usuario']) && $_SESSION['usuario'] === "admin") {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $conn->query("UPDATE usuarios SET Nombre='$nombre', Email='$email' WHERE Id=$id");
    header("Location: index.php");
}

if (isset($_POST['agregar']) && isset($_SESSION['usuario']) && $_SESSION['usuario'] === "admin") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $clave = password_hash($_POST['clave'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO usuarios (Nombre, Email, Clave) VALUES ('$nombre', '$email', '$clave')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>INICIO SEGURO</title>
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

        <?php if (!isset($_SESSION['usuario'])): ?>
            <h2>INICIO</h2>
            <form action="" method="POST">
                <label for="usuario">NOMBRE DE USUARIO</label>
                <input type="text" id="usuario" name="usuario" placeholder="Ingresa tu usuario" required>

                <label for="clave">CONTRASEÑA</label>
                <input type="password" id="clave" name="clave" placeholder="Ingresa tu contraseña" required>

                <button type="submit">INICIAR SESIÓN</button>
            </form>

            <a href="Recuperar.php">¿OLVIDASTE TU CONTRASEÑA?</a>
            <a href="Register.php">CREAR CUENTA</a>

        <?php else: ?>
            <h2>📋 Datos de Usuarios</h2>
            <p>Bienvenido, <?php echo $_SESSION['usuario']; ?> | <a href="index.php?logout=1">Cerrar sesión</a></p>

            <table border="1" cellpadding="5">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <?php if ($_SESSION['usuario'] === "admin"): ?>
                        <th>Acciones</th><?php endif; ?>
                </tr>
                <?php
                $datos = $conn->query("SELECT Id, Nombre, Email FROM usuarios");
                while ($fila = $datos->fetch_assoc()) {
                    echo "<tr>";
                    if ($_SESSION['usuario'] === "admin") {
                        echo "<form method='POST' action='index.php'>";
                        echo "<td>" . $fila['Id'] . "<input type='hidden' name='id' value='" . $fila['Id'] . "'></td>";
                        echo "<td><input type='text' name='nombre' value='" . $fila['Nombre'] . "'></td>";
                        echo "<td><input type='text' name='email' value='" . $fila['Email'] . "'></td>";
                        echo "<td>
        <button type='submit' name='editar'>Guardar</button>
        <button type='submit' name='eliminar' value='" . $fila['Id'] . "' onclick=\"return confirm('¿Seguro que deseas eliminar este usuario?');\">Eliminar</button>
      </td>";

                        echo "</form>";
                    } else {
                        echo "<td>" . $fila['Id'] . "</td>";
                        echo "<td>" . $fila['Nombre'] . "</td>";
                        echo "<td>" . $fila['Email'] . "</td>";
                    }
                    echo "</tr>";
                }
                ?>
            </table>

            <?php if ($_SESSION['usuario'] === "admin"): ?>
                <h3>➕ Agregar nuevo usuario</h3>
                <form method="POST" action="index.php">
                    <input type="text" name="nombre" placeholder="Nombre" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="clave" placeholder="Contraseña" required>
                    <button type="submit" name="agregar">Agregar</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>

</html>