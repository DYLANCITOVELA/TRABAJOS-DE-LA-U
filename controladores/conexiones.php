<?php
function conexion($servidor = "localhost", $bdname = "examen_final", $usuario = "root", $password = "") {
    try {
        $bd = new PDO("mysql:host=$servidor;dbname=$bdname;charset=utf8mb4", $usuario, $password);
        $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $bd;
    } catch (PDOException $e) {
        echo "¡Error de conexión!: " . $e->getMessage();
        exit();
    }
}
?>
