<?php
session_start();
require_once 'controladores/conexiones.php';
require 'librerias/PHPMailer/src/PHPMailer.php';
require 'librerias/PHPMailer/src/SMTP.php';
require 'librerias/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$conn = conexion();

// Verificamos si hay sesión activa
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Obtener ID del usuario desde el GET
if (!isset($_GET['id'])) {
    echo "ID no proporcionado.";
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    echo "Usuario no encontrado.";
    exit();
}

// Si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mensaje = trim($_POST['mensaje']);

    if (empty($mensaje)) {
        $error = "El mensaje no puede estar vacío.";
    } else {
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'dylanvelabarrenechea1@gmail.com'; 
            $mail->Password = 'gfil nmie zbof xgrr'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('dylanvelabarrenechea1@gmail.com', 'Administrador');
            $mail->addAddress($usuario['email'], $usuario['nombre'] . ' ' . $usuario['apellido']);
            $mail->Subject = 'Mensaje personalizado desde el sistema';
            $mail->Body = $mensaje;

            $mail->send();
            $exito = "Mensaje enviado correctamente.";
        } catch (Exception $e) {
            $error = "Error al enviar el mensaje: " . $mail->ErrorInfo;
        }
    }
}
?>

<?php include 'partials/header.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">Enviar correo a <?= htmlspecialchars($usuario['nombre']) ?> <?= htmlspecialchars($usuario['apellido']) ?></h2>

    <?php if (isset($exito)): ?>
        <div class="alert alert-success"><?= $exito ?></div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="mensaje" class="form-label">Mensaje personalizado:</label>
            <textarea name="mensaje" id="mensaje" rows="6" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enviar correo</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>

<?php include 'partials/footer.php'; ?>
