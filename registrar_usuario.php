<?php
// CONFIGURACIÓN DE BASE DE DATOS
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_de_datos = "registro_usuarios";

// CONEXIÓN
$conn = new mysqli($host, $usuario, $contrasena, $base_de_datos);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// OBTENER DATOS
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Validar contraseñas
    if ($password !== $confirm_password) {
        die("Las contraseñas no coinciden. <a href='index.html'>Volver</a>");
    }

    // Encriptar contraseña
    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    // INSERT
    $stmt = $conn->prepare("INSERT INTO usuarios (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password_hash);

    if ($stmt->execute()) {
        echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'>";
        echo "<link rel='stylesheet' href='registro.css'>";
        echo "<title>Registro exitoso</title></head><body>";
        echo "<div class='register-container'>";
        echo "<h2>✅ Registro exitoso</h2>";
        echo "<p>Tu cuenta ha sido creada correctamente.</p>";
        echo "<a class='submit-btn' href='index.html'>Volver al formulario</a>";
        echo "</div></body></html>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>
