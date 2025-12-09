<?php
// Incluye el archivo de conexión a la base de datos (database.php)
require_once 'database.php';

// Verifica si la solicitud se hizo mediante el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoge los datos del formulario de manera segura
    $nombre = htmlspecialchars($_POST['nombre']);
    $apellido = htmlspecialchars($_POST['apellido']);
    $email = htmlspecialchars($_POST['email']);
    $carrera = htmlspecialchars($_POST['carrera']);
    $semestre = htmlspecialchars($_POST['semestre']);
    
    // Prepara la consulta SQL para evitar inyecciones SQL
    // La consulta no incluye 'id' porque la base de datos lo genera automáticamente
    $sql = "INSERT INTO alumnos (nombre, apellido, email, carrera, semestre) VALUES (?, ?, ?, ?, ?)";
    
    // Prepara la declaración
    $stmt = $conn->prepare($sql);
    
    // Vincula los parámetros a la declaración
    $stmt->bind_param("sssss", $nombre, $apellido, $email, $carrera, $semestre);
    
    // Ejecuta la declaración
    if ($stmt->execute()) {
        header("Location: confirmacion.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    
    // Cierra la declaración y la conexión
    $stmt->close();
    $conn->close();
}
?>