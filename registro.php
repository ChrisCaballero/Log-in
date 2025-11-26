<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="form-box" id="register-form"> 

        <?php if (isset($_SESSION['error_registro'])): ?>
            <p class="bad"><?php echo $_SESSION['error_registro']; ?></p>
            <?php unset($_SESSION['error_registro']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['exito_registro'])): ?>
            <p class="good"><?php echo $_SESSION['exito_registro']; ?></p>
            <?php unset($_SESSION['exito_registro']); ?>
        <?php endif; ?>

        <form action="registrar_usuario.php" method="POST"> 
            <h1>Registro</h1>
            <p>Usuario: <input type="text" placeholder="nombre" name="nombre"></p>
            <p>E-mail: <input type="email" placeholder="email" name="email"></p>
            <p>Contraseña: <input type="password" placeholder="contraseña" name="contraseña"></p>

            <button type="submit" name="Registrar">Registrar</button>
            <p>¿Ya tienes una cuenta? <a href="index.php">Login</a></p>
        </form>

    </div>
</div>

</body>
</html>
