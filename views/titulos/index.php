<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = new Database();
$modelo = new Titulo($db->conectar());

$titulos = $modelo->getAll();
$publicadores = $modelo->getPublicadores();

$editoriales = [];

foreach ($publicadores as $pub) {
    $editoriales[$pub['id_pub']] = $pub['nombre_pub'];
}

function escapar($valor): string
{
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BookManager - Gestión de títulos</title>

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

        .table td {
            vertical-align: middle;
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

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3 mb-4">

                <div>

                    <h2>Gestión de títulos</h2>

                    <p class="text-muted">
                        Administración de libros registrados.
                    </p>

                </div>

                <a href="crear.php"
                   class="btn btn-primary">

                    + Nuevo título

                </a>

            </div>

            <div class="card shadow-sm">

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-striped table-hover">

                            <thead class="table-dark">

                                <tr>
                                    <th>Código</th>
                                    <th>Título</th>
                                    <th>Tipo</th>
                                    <th>Editorial</th>
                                    <th>Precio</th>
                                    <th>Acciones</th>
                                </tr>

                            </thead>

                            <tbody>

                            <?php foreach ($titulos as $libro): ?>

                                <tr>

                                    <td>
                                        <?= escapar($libro['id_titulo']) ?>
                                    </td>

                                    <td>
                                        <?= escapar($libro['titulo']) ?>
                                    </td>

                                    <td>
                                        <?= escapar($libro['tipo']) ?>
                                    </td>

                                    <td>
                                        <?= escapar(
                                            $editoriales[$libro['id_pub']]
                                            ?? $libro['id_pub']
                                        ) ?>
                                    </td>

                                    <td>

                                        <?php if ($libro['precio'] !== null): ?>

                                            $<?= number_format(
                                                (float) $libro['precio'],
                                                2
                                            ) ?>

                                        <?php else: ?>

                                            No definido

                                        <?php endif; ?>

                                    </td>

                                    <td class="text-nowrap">

                                        <a href="editar.php?id=<?= urlencode($libro['id_titulo']) ?>"
                                           class="btn btn-warning btn-sm">

                                            Editar

                                        </a>

                                        <a href="eliminar.php?id=<?= urlencode($libro['id_titulo']) ?>"
                                           class="btn btn-danger btn-sm">

                                            Eliminar

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            <?php if (empty($titulos)): ?>

                                <tr>

                                    <td colspan="6"
                                        class="text-center">

                                        No hay títulos registrados.

                                    </td>

                                </tr>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <p class="text-center text-muted mt-4">
                BookManager © 2026 | Proyecto Final Universitario
            </p>

        </main>

    </div>

</div>

</body>

</html>