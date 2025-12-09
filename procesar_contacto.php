<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST['nombre']);
    $email = htmlspecialchars($_POST['email']);
    $mensaje = htmlspecialchars($_POST['mensaje']);
    
    if (!empty($nombre) && !empty($email) && !empty($mensaje)) {
        $sql = "INSERT INTO contactos (nombre, email, mensaje) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nombre, $email, $mensaje);
        
        if ($stmt->execute()) {
            header("Location: confirmacion.html");
            exit();
        } else {
            header("Location: contacto.html?status=error");
            exit();
        }
        
        $stmt->close();
    } else {
        header("Location: contacto.html?status=incomplete");
        exit();
    }
} else {
    header("Location: contacto.html");
    exit();
}
?>