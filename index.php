
<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$database = new Database();
$db = $database->connect();

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$tiendas = $tiendaModel->getAll();
$titulos = $tituloModel->getAll();
$publicadores = $tituloModel->getPublicadores();

$totalTiendas = count($tiendas);
$totalTitulos = count($titulos);
$totalPublicadores = count($publicadores);

$pageTitle = 'Panel de control';
$currentPage = 'inicio';

require_once __DIR__ . '/includes/header.php';

?>

<div class="mb-4">
    <h2 class="fw-bold">Panel de control</h2>
    <p class="text-muted">
        Bienvenido a BookManager, tu sistema de gestión de librería.
    </p>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="card dashboard-card shadow-sm">
            <div class="card-body">
                <div class="card-icon mb-2">🏬</div>
                <h6 class="text-muted">Total de tiendas</h6>
                <h2 class="fw-bold"><?= $totalTiendas ?></h2>
                <a href="views/tiendas/index.php"
                   class="btn btn-outline-primary btn-sm">
                    Ver tiendas
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card dashboard-card shadow-sm">
            <div class="card-body">
                <div class="card-icon mb-2">📚</div>
                <h6 class="text-muted">Total de títulos</h6>
                <h2 class="fw-bold"><?= $totalTitulos ?></h2>
                <a href="views/titulos/index.php"
                   class="btn btn-outline-primary btn-sm">
                    Ver títulos
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card dashboard-card shadow-sm">
            <div class="card-body">
                <div class="card-icon mb-2">🏢</div>
                <h6 class="text-muted">Total de publicadores</h6>
                <h2 class="fw-bold"><?= $totalPublicadores ?></h2>
            </div>
        </div>
    </div>

</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Últimos títulos registrados</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Código</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Publicador</th>
                        <th>Precio</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach (array_slice($titulos, 0, 5) as $titulo): ?>
                        <tr>
                            <td><?= htmlspecialchars($titulo['id_titulo']) ?></td>
                            <td><?= htmlspecialchars($titulo['titulo']) ?></td>
                            <td><?= htmlspecialchars($titulo['tipo']) ?></td>
                            <td><?= htmlspecialchars($titulo['nombre_pub'] ?? 'Sin publicador') ?></td>
                            <td>
                                <?= $titulo['precio'] !== null
                                    ? '$' . number_format((float) $titulo['precio'], 2)
                                    : 'No disponible' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($titulos)): ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                No hay títulos registrados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
