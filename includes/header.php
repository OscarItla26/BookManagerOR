
<?php
$pageTitle = $pageTitle ?? 'BookManager';
$currentPage = $currentPage ?? 'inicio';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | BookManager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/bookmanager/assets/css/styles.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid px-4">

        <a class="navbar-brand fw-bold" href="/bookmanager/">
            <span class="text-info">BOOK</span>MANAGER
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'inicio' ? 'active' : '' ?>"
                       href="/bookmanager/">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'tiendas' ? 'active' : '' ?>"
                       href="/bookmanager/views/tiendas/index.php">Tiendas</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'titulos' ? 'active' : '' ?>"
                       href="/bookmanager/views/titulos/index.php">Títulos</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<main class="container-fluid px-4 py-4">
