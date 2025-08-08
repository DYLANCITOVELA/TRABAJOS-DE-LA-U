<?php
require_once 'conexiones.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $email = trim($_POST['email']);
    $perfil = isset($_POST['perfil']) ? intval($_POST['perfil']) : 1; // 1 por defecto (usuario normal)

    if ($nombre && $apellido && $email) {
        $conn = conexion();

        // Verificar si el correo ya está registrado
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            header("Location: ../registro.php?error=correo_existente");
            exit();
        }

        // Insertar nuevo usuario
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, apellido, email, perfil) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$nombre, $apellido, $email, $perfil])) {
            header("Location: ../login.php?registro=exitoso");
            exit();
        } else {
            header("Location: ../registro.php?error=registro_fallido");
            exit();
        }
    } else {
        header("Location: ../registro.php?error=datos_incompletos");
        exit();
    }
} else {
    header("Location: ../registro.php");
    exit();
}
