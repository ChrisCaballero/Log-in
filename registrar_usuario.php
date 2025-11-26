<?php
session_start();
include("db.php");

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$contraseña = $_POST['contraseña'];

// Validar campos vacíos
if (empty($nombre) || empty($email) || empty($contraseña)) {
    $_SESSION['error_registro'] = "Campos incompletos";
    header("Location: registro.php");
    exit();
}

// Insertar en la tabla registro
$sql_registro = "INSERT INTO registro (nombre, email, contraseña) 
                 VALUES ('$nombre', '$email', '$contraseña')";

if (mysqli_query($conexion, $sql_registro)) {

    // Insertar también en la tabla usuarios (solo nombre y contraseña)
    $sql_usuarios = "INSERT INTO usuarios (usuario, contraseña)
                     VALUES ('$nombre', '$contraseña')";

    mysqli_query($conexion, $sql_usuarios);

    $_SESSION['exito_registro'] = "Registro completado";
    header("Location: registro.php");
    exit();
    
} else {

    $_SESSION['error_registro'] = "Error al registrar usuario";
    header("Location: registro.php");
    exit();
}

mysqli_close($conexion);

