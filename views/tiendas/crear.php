<?php
session_start();

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = new Database();
$tienda = new Tienda($db->conectar());

$error = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [
        'id_tienda' => trim($_POST['id_tienda'] ?? ''),
        'nombre_tienda' => trim($_POST['nombre_tienda'] ?? ''),
        'direcc_tienda' => trim($_POST['direcc_tienda'] ?? ''),
        'ciudad' => trim($_POST['ciudad'] ?? ''),
        'estado' => trim($_POST['estado'] ?? ''),
        'pais' => trim($_POST['pais'] ?? ''),
        'cod_postal' => trim($_POST['cod_postal'] ?? ''),
        'terminos' => trim($_POST['terminos'] ?? '')
    ];

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        $error = 'Solicitud no válida.';

    } elseif (!preg_match('/^[0-9]{4}$/', $datos['id_tienda'])) {
        $error = 'El código debe contener cuatro números.';

    } elseif ($datos['nombre_tienda'] === '') {
        $error = 'El nombre de la tienda es obligatorio.';

    } else {
        try {
            if ($tienda->getById($datos['id_tienda'])) {
                $error = 'El código de la tienda ya existe.';
            } elseif ($tienda->create($datos)) {
                header('Location: index.php');
                exit;
            } else {
                $error = 'No se pudo registrar la tienda.';
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'No se pudo guardar. Verifica los datos.';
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

    <title>BookManager - Nueva tienda</title>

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

            <h2>Registrar nueva tienda</h2>

            <p class="text-muted">
                Complete los datos de la tienda.
            </p>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <form method="POST">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="id_tienda" class="form-label">
                                    Código de tienda
                                </label>

                                <input type="text"
                                       id="id_tienda"
                                       name="id_tienda"
                                       class="form-control"
                                       maxlength="4"
                                       pattern="[0-9]{4}"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="nombre_tienda" class="form-label">
                                    Nombre de la tienda
                                </label>

                                <input type="text"
                                       id="nombre_tienda"
                                       name="nombre_tienda"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="col-md-12">
                                <label for="direcc_tienda" class="form-label">
                                    Dirección
                                </label>

                                <input type="text"
                                       id="direcc_tienda"
                                       name="direcc_tienda"
                                       class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label for="ciudad" class="form-label">
                                    Ciudad
                                </label>

                                <input type="text"
                                       id="ciudad"
                                       name="ciudad"
                                       class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label for="estado" class="form-label">
                                    Estado
                                </label>

                                <input type="text"
                                       id="estado"
                                       name="estado"
                                       class="form-control"
                                       maxlength="2">
                            </div>

                            <div class="col-md-6">
                                <label for="pais" class="form-label">
                                    País
                                </label>

                                <input type="text"
                                       id="pais"
                                       name="pais"
                                       class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label for="cod_postal" class="form-label">
                                    Código postal
                                </label>

                                <input type="text"
                                       id="cod_postal"
                                       name="cod_postal"
                                       class="form-control">
                            </div>

                            <div class="col-md-12">
                                <label for="terminos" class="form-label">
                                    Términos de pago
                                </label>

                                <input type="text"
                                       id="terminos"
                                       name="terminos"
                                       class="form-control">
                            </div>

                        </div>

                        <div class="mt-4">

                            <button type="submit"
                                    class="btn btn-success">
                                Guardar tienda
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