<?php
session_start();
require_once 'controladores/conexiones.php';
$conn = conexion();

// Verificar si el usuario está logueado
if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] != 9) {
    header('Location: login.php');
    exit();
}

// Obtener todos los usuarios registrados
$stmt = $conn->prepare("SELECT * FROM usuarios");
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'partials/header.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Lista de usuarios registrados</h2>
    
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Correo Electrónico</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                    <td><?= htmlspecialchars($usuario['apellido']) ?></td>
                    <td><?= htmlspecialchars($usuario['email']) ?></td>
                    <td>
                        <a href="enviar_correo.php?id=<?= $usuario['id'] ?>" class="btn btn-primary btn-sm">
                            Enviar correo
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-center mt-4">
        <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
