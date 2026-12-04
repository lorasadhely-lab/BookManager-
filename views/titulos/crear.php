<?php
session_start();

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = new Database();
$modelo = new Titulo($db->conectar());

$publicadores = $modelo->getPublicadores();
$error = '';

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

$datos = [
    'id_titulo' => '',
    'titulo' => '',
    'tipo' => '',
    'id_pub' => '',
    'precio' => '',
    'avance' => '0',
    'total_ventas' => '0',
    'notas' => '',
    'fecha_pub' => date('Y-m-d'),
    'contrato' => '1'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($datos as $campo => $valor) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }

    $idsPublicadores = array_column(
        $publicadores,
        'id_pub'
    );

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        $error = 'Solicitud no válida.';

    } elseif (
        $datos['id_titulo'] === '' ||
        mb_strlen($datos['id_titulo']) > 6 ||
        $datos['titulo'] === '' ||
        mb_strlen($datos['titulo']) > 60 ||
        $datos['tipo'] === '' ||
        mb_strlen($datos['tipo']) > 15 ||
        mb_strlen($datos['notas']) > 255
    ) {
        $error = 'Verifica los campos obligatorios y su longitud.';

    } elseif (!in_array(
        $datos['id_pub'],
        $idsPublicadores,
        true
    )) {
        $error = 'Selecciona una editorial válida.';

    } elseif (
        !is_numeric($datos['precio']) ||
        $datos['precio'] < 0
    ) {
        $error = 'El precio debe ser un número mayor o igual a cero.';

    } elseif (
        !is_numeric($datos['avance']) ||
        $datos['avance'] < 0 ||
        filter_var(
            $datos['total_ventas'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => 2147483647]]
        ) === false
    ) {
        $error = 'Verifica el avance y las ventas.';

    } elseif (
        !in_array($datos['contrato'], ['0', '1'], true)
    ) {
        $error = 'Selecciona un contrato válido.';

    } else {

        $fecha = DateTime::createFromFormat(
            '!Y-m-d',
            $datos['fecha_pub']
        );

        if (
            !$fecha ||
            $fecha->format('Y-m-d') !== $datos['fecha_pub']
        ) {
            $error = 'Introduce una fecha válida.';

        } else {

            try {

                $registro = $datos;

                $registro['fecha_pub'] =
                    $fecha->format('Y-m-d H:i:s');

                if ($modelo->create($registro)) {
                    header('Location: index.php');
                    exit;
                }

                $error = 'No se pudo guardar el título.';

            } catch (PDOException $e) {

                error_log($e->getMessage());

                $error = 'No se pudo registrar el libro. Verifica los datos y el código.';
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

    <title>BookManager - Nuevo título</title>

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

            <h4 class="text-white mb-4">
                BookManager
            </h4>

            <a href="../../index.php">Inicio</a>
            <a href="../tiendas/index.php">Tiendas</a>
            <a href="index.php">Títulos</a>

        </aside>

        <main class="col-md-9 col-lg-10 p-4">

            <h2>Registrar nuevo título</h2>

            <p class="text-muted">
                Complete los datos del nuevo libro.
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

                            <div class="col-md-4">

                                <label for="id_titulo" class="form-label">
                                    Código del título
                                </label>

                                <input type="text"
                                       id="id_titulo"
                                       name="id_titulo"
                                       class="form-control"
                                       maxlength="6"
                                       value="<?= escapar($datos['id_titulo']) ?>"
                                       required>

                            </div>

                            <div class="col-md-8">

                                <label for="titulo" class="form-label">
                                    Nombre del libro
                                </label>

                                <input type="text"
                                       id="titulo"
                                       name="titulo"
                                       class="form-control"
                                       maxlength="60"
                                       value="<?= escapar($datos['titulo']) ?>"
                                       required>

                            </div>

                            <div class="col-md-6">

                                <label for="tipo" class="form-label">
                                    Tipo o categoría
                                </label>

                                <input type="text"
                                       id="tipo"
                                       name="tipo"
                                       class="form-control"
                                       maxlength="15"
                                       value="<?= escapar($datos['tipo']) ?>"
                                       required>

                            </div>

                            <div class="col-md-6">

                                <label for="id_pub" class="form-label">
                                    Editorial
                                </label>

                                <select id="id_pub"
                                        name="id_pub"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        Seleccione una editorial
                                    </option>

                                    <?php foreach ($publicadores as $pub): ?>

                                        <option
                                            value="<?= escapar($pub['id_pub']) ?>"
                                            <?= $datos['id_pub'] === $pub['id_pub'] ? 'selected' : '' ?>>

                                            <?= escapar($pub['nombre_pub']) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="col-md-4">

                                <label for="precio" class="form-label">
                                    Precio
                                </label>

                                <input type="number"
                                       id="precio"
                                       name="precio"
                                       class="form-control"
                                       min="0"
                                       step="0.01"
                                       value="<?= escapar($datos['precio']) ?>"
                                       required>

                            </div>

                            <div class="col-md-4">

                                <label for="avance" class="form-label">
                                    Avance
                                </label>

                                <input type="number"
                                       id="avance"
                                       name="avance"
                                       class="form-control"
                                       min="0"
                                       step="0.01"
                                       value="<?= escapar($datos['avance']) ?>"
                                       required>

                            </div>

                            <div class="col-md-4">

                                <label for="total_ventas" class="form-label">
                                    Total de ventas
                                </label>

                                <input type="number"
                                       id="total_ventas"
                                       name="total_ventas"
                                       class="form-control"
                                       min="0"
                                       value="<?= escapar($datos['total_ventas']) ?>"
                                       required>

                            </div>

                            <div class="col-md-6">

                                <label for="fecha_pub" class="form-label">
                                    Fecha de publicación
                                </label>

                                <input type="date"
                                       id="fecha_pub"
                                       name="fecha_pub"
                                       class="form-control"
                                       value="<?= escapar($datos['fecha_pub']) ?>"
                                       required>

                            </div>

                            <div class="col-md-6">

                                <label for="contrato" class="form-label">
                                    Contrato
                                </label>

                                <select id="contrato"
                                        name="contrato"
                                        class="form-select">

                                    <option value="1"
                                        <?= $datos['contrato'] === '1' ? 'selected' : '' ?>>
                                        Sí
                                    </option>

                                    <option value="0"
                                        <?= $datos['contrato'] === '0' ? 'selected' : '' ?>>
                                        No
                                    </option>

                                </select>

                            </div>

                            <div class="col-12">

                                <label for="notas" class="form-label">
                                    Notas
                                </label>

                                <textarea id="notas"
                                          name="notas"
                                          class="form-control"
                                          maxlength="255"
                                          rows="3"><?= escapar($datos['notas']) ?></textarea>

                            </div>

                            <div class="col-12 mt-4">

                                <button type="submit"
                                        class="btn btn-success">
                                    Guardar título
                                </button>

                                <a href="index.php"
                                   class="btn btn-secondary">
                                    Cancelar
                                </a>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </main>

    </div>

</div>

</body>
</html>