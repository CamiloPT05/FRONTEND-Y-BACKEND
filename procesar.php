<?php
require "conexion.php"; // 🔗 enlace con la BD

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $clave  = trim($_POST['clave'] ?? '');

    if (!empty($nombre) && !empty($correo) && !empty($clave)) {
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, clave) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $correo, $clave);

        if ($stmt->execute()) {
            $respuesta = ["status" => "success", "mensaje" => "✅ Registro guardado"];
        } else {
            $respuesta = ["status" => "error", "mensaje" => "❌ Error: " . $conn->error];
        }

        $stmt->close();
    } else {
        $respuesta = ["status" => "error", "mensaje" => "❌ Campos vacíos"];
    }

    header("Content-Type: application/json");
    echo json_encode($respuesta);
    exit;
}
?>

?>

