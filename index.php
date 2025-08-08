<?php
session_start();
require_once 'controladores/conexiones.php';
$conn = conexion();

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (!empty($email)) {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            $_SESSION['usuario'] = $usuario['nombre'] . ' ' . $usuario['apellido'];
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['perfil'] = $usuario['perfil'];

            // Redirigir a la página de usuarios
            header("Location: usuarios.php");
            exit();
        } else {
            $mensaje = '<div class="alert alert-danger">Correo no registrado. <a href="registro.php">Regístrate aquí</a>.</div>';
        }
    } else {
        $mensaje = '<div class="alert alert-warning">Por favor ingresa tu correo electrónico.</div>';
    }
}
?>

<?php include 'partials/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card">
                <div class="card-header text-center">
                    <h4>Iniciar Sesión</h4>
                </div>
                <div class="card-body">
                    <?= $mensaje ?>

                    <form method="POST" action="index.php">
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" name="email" class="form-control" required placeholder="ejemplo@correo.com">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
