<?php
session_start();

$usuario = $_POST['usuario'];
$contraseña = $_POST['contraseña'];

include('db.php');

// Consulta segura
$consulta = "SELECT * FROM usuarios WHERE usuario='$usuario' AND contraseña='$contraseña'";
$resultado = mysqli_query($conexion, $consulta);

$filas = mysqli_num_rows($resultado);

if ($filas > 0) {
    // Login correcto
    $_SESSION['usuario'] = $usuario;
    header("Location: home.php");
    exit();
} else {
    // Login incorrecto → guardar mensaje en sesión
    $_SESSION['error_login'] = "Error en la autenticación";
    header("Location: index.php");
    exit();
}

mysqli_free_result($resultado);
mysqli_close($conexion);
