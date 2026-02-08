<?php
// DATOS DE CONEXIÓN (Estándar para XAMPP)
// -----------------------------------------------------
$servidor = "localhost";      // El servidor es tu propia computadora
$usuario = "root";            // Usuario administrador por defecto en XAMPP
$password = "";               // En XAMPP la contraseña viene VACÍA por defecto
$base_datos = "inventario_simple"; // El nombre exacto de la BD que creaste

// 1. CREAR LA CONEXIÓN
// Usamos "new mysqli" que es la forma moderna de conectar
$conn = new mysqli($servidor, $usuario, $password, $base_datos);

// 2. VERIFICAR SI HUBO ERROR
// Si la conexión falla, el código se detiene (die) y te muestra el error
if ($conn->connect_error) {
    die("Error fatal de conexión: " . $conn->connect_error);
}

// 3. CONFIGURAR CARACTERES
// Esto es vital para que las tildes y la 'ñ' se vean bien
$conn->set_charset("utf8");
?>