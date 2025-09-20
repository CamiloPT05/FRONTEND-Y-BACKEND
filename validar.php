<?php
session_start();
include("conexion.php");

$usuario = $_POST['usuario'];
$clave   = $_POST['clave'];
$clave_encriptada = md5($clave);    
$sql = "SELECT * FROM usuarios WHERE nombre='$usuario' AND clave='$clave_encriptada' LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['usuario'] = $usuario;
    header("Location: panel.php");
    exit();
} else {
    echo "<script>alert('Usuario o contraseña incorrectos'); window.location='login.php';</script>";
}
?>
