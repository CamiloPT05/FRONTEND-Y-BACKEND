<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

include("conexion.php");

$sql = "SELECT * FROM datos"; // tabla donde tienes la información
$result = $conn->query($sql);

echo "<h2>Bienvenido " . $_SESSION['usuario'] . "</h2>";
echo "<table border='1'>
<tr><th>ID</th><th>Nombre</th><th>Email</th></tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>".$row["id"]."</td>
        <td>".$row["nombre"]."</td>
        <td>".$row["email"]."</td>
    </tr>";
}
echo "</table>";
?>