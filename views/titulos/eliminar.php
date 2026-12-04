
<?php
session_start();

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = new Database();
$modelo = new Titulo($db->conectar());

$id = $_GET['id'] ?? '';
$error = '';

if (!is_string($id) || $id === '' || strlen($id) > 6) {
    header('Location: index.php');
    exit;
}

$libro = $modelo->getById($id);

if (!$libro) {
    header('Location: index.php');
    exit;
}

if (empty($_SESSION['csrf_eliminar_titulo'])) {
    $_SESSION['csrf_eliminar_titulo'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals(
        $_SESSION['csrf_eliminar_titulo'],
        $token
    )) {
        $error = 'Solicitud no válida. Intente nuevamente.';
    } else {
        try {
            if ($modelo->delete($id)) {
                unset($_SESSION['csrf_eliminar_titulo']);
                header('Location: index.php');
                exit;
            }

            $error = 'No se pudo eliminar el título.';

        } catch (PDOException $e) {
            error_log($e->getMessage());

            $error = 'No se puede eliminar el título. Puede estar relacionado con otros registros.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Eliminar título | BookManager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body {
            background-color: #f2f4f7;
            font-family: system-ui, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #17234d;
            color: white;
            padding: 20px 16px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background-color: #293969;
        }

        .contenido {
            padding: 25px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 6px rgba(0,0,0,.08);
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }
        }

    </style>

</head>

<body>

<div class="container-fluid">

    <div class="row">

        <aside class="col-md-2 sidebar">

            <h4 class="fw-bold mb-4">BookManager</h4>

            <a href="../../index.php">Inicio</a>

            <a href="../tiendas/index.php">Tiendas</a>

            <a href="index.php">Títulos</a>

        </aside>

        <main class="col-md-10 contenido">

            <h2>Eliminar título</h2>

            <p class="text-muted">
                Confirmación de eliminación de registro.
            </p>

            <?php if ($error !== ''): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>

            <?php endif; ?>

            <div class="card p-4">

                <div class="alert alert-warning">

                    <h5>
                        ¿Está seguro de eliminar este título?
                    </h5>

                    <p>
                        Esta acción no se puede deshacer.
                    </p>

                </div>

                <p>
                    <strong>Código:</strong>

                    <?= htmlspecialchars($libro['id_titulo'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Título:</strong>

                    <?= htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Tipo:</strong>

                    <?= htmlspecialchars($libro['tipo'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Precio:</strong>

                    <?= $libro['precio'] !== null
                        ? '$' . number_format((float)$libro['precio'], 2)
                        : 'No definido' ?>
                </p>

                <form method="POST">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= htmlspecialchars($_SESSION['csrf_eliminar_titulo'], ENT_QUOTES, 'UTF-8') ?>">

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

            <p class="text-center text-muted mt-4">
                BookManager © 2026 | Proyecto Final Universitario
            </p>

        </main>

    </div>

</div>

</body>
</html>
