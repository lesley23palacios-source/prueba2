<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Función para verificar permisos
function verificarRol($rolesPermitidos = []) {
    if (!in_array($_SESSION['rol'], $rolesPermitidos)) {
        echo "<div class='alert alert-danger'> No tienes permisos para acceder a esta sección.</div>";
        exit();
    }
}
?>