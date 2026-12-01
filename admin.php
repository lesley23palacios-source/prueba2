<?php
$conn = new mysqli("localhost", "root", "", "historia_clinicaa");

$usuario = "admin";
$password = password_hash("12345", PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (usuario, password, rol) VALUES ('$usuario', '$password', 'admin')";
$conn->query($sql);

echo "Usuario admin creado con contraseña 12345";
