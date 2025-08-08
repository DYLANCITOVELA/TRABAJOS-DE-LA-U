<?php
require_once 'controladores/conexiones.php';
$conn = conexion();

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $email    = trim($_POST['email']);
    $perfil   = 9; // Asignamos perfil 9 por defecto (admin)

    if ($nombre && $apellido && $email) {
        // Verificamos si ya existe
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $mensaje = '<div class="alert alert-danger">Este correo ya está registrado.</div>';
        } else {
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, apellido, email, perfil) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombre, $apellido, $email, $perfil]);
            $mensaje = '<div class="alert alert-success">Usuario registrado exitosamente.</div>';
        }
    } else {
        $mensaje = '<div class="alert alert-warning">Complete todos los campos.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <h4 class="card-title text-center mb-4">Registrar Usuario</h4>
                <?= $mensaje ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" name="apellido" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Registrar</button>
                </form>
                <div class="text-center mt-3">
                    <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
