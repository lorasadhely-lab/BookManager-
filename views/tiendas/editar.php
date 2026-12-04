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

$campos = [
    'nombre_tienda' => ['Nombre de la tienda', 40],
    'direcc_tienda' => ['Dirección', 40],
    'ciudad' => ['Ciudad', 15],
    'estado' => ['Estado', 2],
    'pais' => ['País', 3],
    'cod_postal' => ['Código postal', 5],
    'terminos' => ['Términos de pago', 6]
];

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

        foreach ($campos as $campo => $config) {
            $datos[$campo] = trim($_POST[$campo] ?? '');

            if (mb_strlen($datos[$campo]) > $config[1]) {
                $error = 'El campo ' . $config[0]
                       . ' supera el límite permitido.';
            }
        }

        if ($datos['nombre_tienda'] === '') {
            $error = 'El nombre es obligatorio.';
        }

        if ($error === '') {
            try {
                unset($datos['id_tienda']);

if ($tienda->update($id, $datos)) {
                    header('Location: index.php');
                    exit;
                }

                $error = 'No se pudo actualizar la tienda.';

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = 'Error al actualizar los datos.';
            }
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

    <title>BookManager - Editar tienda</title>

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

            <h2>Editar tienda</h2>

            <p class="text-muted">
                Actualice los datos de la tienda seleccionada.
            </p>

            <?php if ($error !== ''): ?>

                <div class="alert alert-danger">
                    <?= escapar($error) ?>
                </div>

            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <form method="POST">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= escapar($_SESSION['csrf_token']) ?>">

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label for="codigo" class="form-label">
                                    Código de tienda
                                </label>

                                <input type="text"
                                       id="codigo"
                                       class="form-control"
                                       value="<?= escapar($id) ?>"
                                       readonly>

                            </div>

                            <?php foreach ($campos as $campo => $config): ?>

                                <div class="col-md-6">

                                    <label for="<?= escapar($campo) ?>"
                                           class="form-label">
                                        <?= escapar($config[0]) ?>
                                    </label>

                                    <input type="text"
                                           id="<?= escapar($campo) ?>"
                                           name="<?= escapar($campo) ?>"
                                           class="form-control"
                                           maxlength="<?= $config[1] ?>"
                                           value="<?= escapar($datos[$campo] ?? '') ?>"
                                           <?= $campo === 'nombre_tienda' ? 'required' : '' ?>>

                                </div>

                            <?php endforeach; ?>

                        </div>

                        <div class="mt-4">

                            <button type="submit"
                                    class="btn btn-success">
                                Guardar cambios
                            </button>

                            <a href="index.php"
                               class="btn btn-secondary">
                                Cancelar
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </main>

    </div>
</div>

</body>
</html>