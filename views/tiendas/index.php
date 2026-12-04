<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = new Database();
$tienda = new Tienda($db->conectar());
$tiendas = $tienda->getAll();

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

    <title>BookManager - Tiendas</title>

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

            <div class="d-flex flex-wrap justify-content-between
                        align-items-center mb-4">

                <div>
                    <h2>Gestión de tiendas</h2>

                    <p class="text-muted">
                        Administración de tiendas registradas.
                    </p>
                </div>

                <a href="crear.php" class="btn btn-primary">
                    + Nueva tienda
                </a>

            </div>

            <div class="card shadow-sm">

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-striped
                                      table-hover align-middle">

                            <thead class="table-dark">
                                <tr>
                                    <th>Código</th>
                                    <th>Nombre</th>
                                    <th>Dirección</th>
                                    <th>Ciudad</th>
                                    <th>Estado</th>
                                    <th>País</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php foreach ($tiendas as $fila): ?>

                                <tr>
                                    <td><?= escapar($fila['id_tienda']) ?></td>

                                    <td><?= escapar($fila['nombre_tienda']) ?></td>

                                    <td><?= escapar($fila['direcc_tienda']) ?></td>

                                    <td><?= escapar($fila['ciudad']) ?></td>

                                    <td><?= escapar($fila['estado']) ?></td>

                                    <td><?= escapar($fila['pais']) ?></td>

                                    <td>
                                        <a href="editar.php?id=<?= urlencode($fila['id_tienda']) ?>"
                                           class="btn btn-warning btn-sm mb-1">
                                            Editar
                                        </a>

                                        <a href="eliminar.php?id=<?= urlencode($fila['id_tienda']) ?>"
                                           class="btn btn-danger btn-sm mb-1">
                                            Eliminar
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <footer class="text-muted text-center mt-5">
                BookManager &copy; 2026 |
                Proyecto Final Universitario
            </footer>

        </main>

    </div>
</div>

</body>
</html>