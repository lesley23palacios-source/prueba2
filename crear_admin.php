<?php
$conn = new mysqli("localhost", "root", "", "historia_clinicaa");

$usuario = "admin";
$password = password_hash("040998", PASSWORD_DEFAULT); // contraseña inicial
$rol = "admin";

$sql = "INSERT INTO usuarios (usuario, password, rol) VALUES ('$usuario', '$password', '$rol')";

if ($conn->query($sql) === TRUE) {
    echo " Usuario admin creado. Usuario: admin| Contraseña: 040998";
} else {
    echo " Error: " . $conn->error;
}