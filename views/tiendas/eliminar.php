<?php
session_start();

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = new Database();
$tienda = new Tienda($db->conectar());

$id = $_GET['id'] ?? '';
$error = '';

$datos = $tienda->getById($id);

if (!$datos) {
    header('Location: index.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function escapar($valor): string
{
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        $error = 'Solicitud no válida.';

    } else {

        try {

            if ($tienda->delete($id)) {
                header('Location: index.php');
                exit;
            }

            $error = 'No se pudo eliminar la tienda.';

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = 'No se pudo eliminar la tienda. Puede tener registros relacionados.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BookManager - Eliminar tienda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            background-color: #172554;
            min-height: 100vh;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 15px;
            text-decoration: none;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background-color: #2563eb;
        }

        .card {
            border: none;
            border-radius: 15px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar p-3">

            <h4 class="text-white mb-4">BookManager</h4>

            <a href="../../index.php">Inicio</a>
            <a href="index.php">Tiendas</a>
            <a href="../titulos/index.php">Títulos</a>

        </aside>

        <main class="col-md-9 col-lg-10 p-4">

            <h2>Eliminar tienda</h2>

            <p class="text-muted">
                Confirmación de eliminación de registro.
            </p>

            <?php if ($error !== ''): ?>

                <div class="alert alert-danger">
                    <?= escapar($error) ?>
                </div>

            <?php endif; ?>

            <div class="card shadow-sm">

                <div class="card-body p-4">

                    <div class="alert alert-warning">

                        <h5>¿Está seguro de eliminar esta tienda?</h5>

                        <p>
                            Esta acción no se puede deshacer.
                        </p>

                    </div>

                    <p>
                        <strong>Código:</strong>
                        <?= escapar($datos['id_tienda']) ?>
                    </p>

                    <p>
                        <strong>Nombre:</strong>
                        <?= escapar($datos['nombre_tienda']) ?>
                    </p>

                    <p>
                        <strong>Ciudad:</strong>
                        <?= escapar($datos['ciudad']) ?>
                    </p>

                    <form method="POST">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= escapar($_SESSION['csrf_token']) ?>">

                        <button type="submit"
                                class="btn btn-danger">
                            Confirmar eliminación
                        </button>

                        <a href="index.php"
                           class="btn btn-secondary">
                            Cancelar
                        </a>

                    </form>

                </div>

            </div>

        </main>

    </div>
</div>

</body>
</html>