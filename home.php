<?php
require_once __DIR__ . '/conexion.php';

// Verificar conexión
if (!isset($conexion) || !($conexion instanceof mysqli)) {
    die("Error: no se pudo establecer la conexión a la base de datos.");
}


// AGREGAR USUARIO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $numero = trim($_POST['numero'] ?? '');

    if ($nombre !== '' && $correo !== '' && $numero !== '') {
        $stmt = $conexion->prepare("INSERT INTO lista (nombre, correo, numero) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $nombre, $correo, $numero);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: home.php");
    exit;
}

// GUARDAR EDICIÓN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    $id     = intval($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $numero = trim($_POST['numero'] ?? '');

    if ($id > 0 && $nombre !== '' && $correo !== '' && $numero !== '') {
        $stmt = $conexion->prepare("UPDATE lista SET nombre = ?, correo = ?, numero = ? WHERE id = ?");
        $stmt->bind_param('sssi', $nombre, $correo, $numero, $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: home.php");
    exit;
}

// ELIMINAR USUARIO
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    if ($id > 0) {
        $stmt = $conexion->prepare("DELETE FROM lista WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: home.php");
    exit;
}

$check = $conexion->query("SELECT COUNT(*) AS total FROM lista");
if ($check) {
    $total = $check->fetch_assoc()['total'] ?? 0;
    if ($total == 0) {
        $conexion->query("INSERT INTO lista (nombre, correo, numero) VALUES
            ('Juan Pérez','juan@example.com','5551234567'),
            ('María López','maria@example.com','5559876543'),
            ('Carlos Ruiz','carlos@example.com','5555555555')
        ");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Gestión de Usuarios</title>

    <!-- Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Materialize CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <!-- Paleta pastel personalizada -->
    <style>
        body {
            background-color: #FDEEF4; /* Rosa pastel ultra suave */
        }

        h1 {
            text-align: center;
            margin-top: 20px;
            color: #6A1B9A; /* Púrpura suave */
            font-weight: 600;
        }

        table.highlight tbody tr:hover {
            background-color: #FFECB3 !important; /* Durazno pastel muy suave */
        }

        th {
            background-color: #B39DDB !important; /* Lavanda pastel */
            color: white;
            font-weight: bold;
        }

        td {
            background-color: #EDE7F6; /* Lavanda ultra claro */
            color: #4A148C;
        }

        a {
            color: #64B5F6; /* Azul pastel suave */
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .btn-mint {
            background-color: #A5D6A7 !important; /* Verde menta pastel */
        }

        .btn-peach {
            background-color: #FFCCBC !important; /* Durazno pastel */
            color: #4E342E !important;
        }

        .btn-small {
            margin-right: 5px;
        }

    </style>

</head>

<body>

    <h1>Bienvenido!</h1>
    <div class="container">

        <table class="highlight centered striped z-depth-2">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Número</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $editID = isset($_GET['editar']) ? intval($_GET['editar']) : -1;

            $resultado = $conexion->query("SELECT * FROM lista ORDER BY id ASC");
            while ($row = $resultado->fetch_assoc()) {
                $idRow     = $row['id'];
                $nombreRow = htmlspecialchars($row['nombre'], ENT_QUOTES);
                $correoRow = htmlspecialchars($row['correo'], ENT_QUOTES);
                $numeroRow = htmlspecialchars($row['numero'], ENT_QUOTES);

                if ($editID === (int)$idRow) {
            ?>
                <tr>
                    <form method="POST" action="home.php">
                        <td><?= $idRow ?></td>
                        <input type="hidden" name="id" value="<?= $idRow ?>">

                        <td><input type="text" name="nombre" class="validate" value="<?= $nombreRow ?>"></td>
                        <td><input type="email" name="correo" class="validate" value="<?= $correoRow ?>"></td>
                        <td><input type="text" name="numero" class="validate" value="<?= $numeroRow ?>"></td>

                        <td>
                            <button type="submit" name="guardar" class="btn-small btn-mint">Guardar</button>
                            <a href="home.php" class="btn-small btn-peach">Cancelar</a>
                        </td>
                    </form>
                </tr>
            <?php
                } else {
            ?>
                <tr>
                    <td><?= $idRow ?></td>
                    <td><?= $nombreRow ?></td>
                    <td><?= $correoRow ?></td>
                    <td><?= $numeroRow ?></td>
                    <td>
                        <a href="home.php?editar=<?= $idRow ?>" class="blue-text text-lighten-1">Editar</a> |
                        <a href="home.php?eliminar=<?= $idRow ?>" class="red-text text-lighten-1"
                           onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
                    </td>
                </tr>
            <?php
                }
            }
            ?>
            </tbody>

        </table>
    </div>

    <!-- Materialize JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

</body>
</html>
