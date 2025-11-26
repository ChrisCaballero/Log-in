<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="form-box" id="login-form"> 
    <form action="validar.php" method="post"> 
        
        <!-- MENSAJE DE ERROR (ESTILO IGUAL AL DE REGISTRO) -->
        <?php if (isset($_SESSION['error_login'])): ?>
            <p class="bad"><?php echo $_SESSION['error_login']; ?></p>
            <?php unset($_SESSION['error_login']); ?>
        <?php endif; ?>

            <h1>Sistema de Log-in</h1>

            <p>Usuario: <input type="text" placeholder="nombre" name="usuario"></p>
            <p>Contraseña: <input type="password" placeholder="contraseña" name="contraseña"></p>

            <button type="submit" name="Ingresar">Ingresar</button>

            <p> No tienes una cuenta? <a href="registro.php">Registrar</a> </p>
        </form>

    </div>
</div>

</body>
</html>
