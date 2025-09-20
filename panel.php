<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
include("conexion.php");

echo "<h2>Bienvenido, " . $_SESSION['usuario'] . "</h2>";
echo "<a href='agregar.php'>➕ Agregar nuevo</a> | <a href='logout.php'>Cerrar sesión</a><br><br>";

$sql = "SELECT id, nombre, email FROM usuarios";
$result = $conn->query($sql);

echo "<table border='1' cellpadding='10'>
        <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Acciones</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['nombre']."</td>
            <td>".$row['email']."</td>
            <td>
                <a href='editar.php?id=".$row['id']."'>✏️ Editar</a> | 
                <a href='eliminar.php?id=".$row['id']."' onclick=\"return confirm('¿Seguro que quieres eliminar este registro?');\">🗑 Eliminar</a>
            </td>
          </tr>";
}
echo "</table>";
?>
