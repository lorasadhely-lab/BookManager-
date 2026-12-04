<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db = new Database();
$conexion = $db->conectar();

$tienda = new Tienda($conexion);
$titulo = new Titulo($conexion);

$totalTiendas = count($tienda->getAll());
$totalTitulos = count($titulo->getAll());
$totalPublicadores = count($titulo->getPublicadores());
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BookManager - Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

            <a href="index.php">Inicio</a>

            <a href="views/tiendas/index.php">
                Tiendas
            </a>

            <a href="views/titulos/index.php">
                Títulos
            </a>

        </aside>

        <main class="col-md-9 col-lg-10 p-4">

            <h2>Panel de administración</h2>

            <p class="text-muted">
                Bienvenido al sistema de gestión de librería.
            </p>

            <div class="row g-4 mt-3">

                <div class="col-md-4">
                    <div class="card bg-primary text-white shadow-sm">
                        <div class="card-body p-4">
                            <h5>Tiendas registradas</h5>
                            <h1><?= $totalTiendas ?></h1>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-success text-white shadow-sm">
                        <div class="card-body p-4">
                            <h5>Títulos registrados</h5>
                            <h1><?= $totalTitulos ?></h1>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-warning text-dark shadow-sm">
                        <div class="card-body p-4">
                            <h5>Publicadores</h5>
                            <h1><?= $totalPublicadores ?></h1>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card shadow-sm mt-4">
                <div class="card-body p-4">
                    <h4>Acerca del sistema</h4>

                    <p>
                        BookManager es un sistema desarrollado
                        para facilitar la administración de
                        tiendas y títulos de una librería,
                        utilizando PHP orientado a objetos,
                        MySQL, PDO y Bootstrap 5.
                    </p>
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