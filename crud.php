<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== "admin") {
    header("Location: index.php");
    exit();
}

include("conexion.php");

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $conn->query("DELETE FROM datos WHERE id=$id");
    header("Location: crud.php");
}

if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $email  = $_POST['email'];
    $conn->query("INSERT INTO datos (nombre, email) VALUES ('$nombre', '$email')");
    header("Location: crud.php");
}

if (isset($_POST['editar'])) {
    $id     = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email  = $_POST['email'];
    $conn->query("UPDATE datos SET nombre='$nombre', email='$email' WHERE id=$id");
    header("Location: crud.php");
}

$result = $conn->query("SELECT * FROM datos");
?>

<h2>Panel de administración</h2>
<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Acciones</th></tr>
<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <form method="POST" action="crud.php">
        <td><?php echo $row['id']; ?><input type="hidden" name="id" value="<?php echo $row['id']; ?>"></td>
        <td><input type="text" name="nombre" value="<?php echo $row['nombre']; ?>"></td>
        <td><input type="text" name="email" value="<?php echo $row['email']; ?>"></td>
        <td>
            <button type="submit" name="editar">Guardar</button>
            <a href="crud.php?eliminar=<?php echo $row['id']; ?>">Eliminar</a>
        </td>
    </form>
</tr>
<?php } ?>
</table>

<h3>Agregar nuevo</h3>
<form method="POST" action="crud.php">
    Nombre: <input type="text" name="nombre">
    Email: <input type="text" name="email">
    <button type="submit" name="agregar">Agregar</button>
</form>
