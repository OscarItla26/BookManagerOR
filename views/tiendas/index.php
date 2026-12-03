
<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../includes/security.php';

$database = new Database();
$db = $database->connect();

$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$pageTitle = 'Gestión de tiendas';
$currentPage = 'tiendas';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Gestión de tiendas</h2>
        <p class="text-muted mb-0">Administra las tiendas registradas.</p>
    </div>

    <a href="crear.php" class="btn btn-primary">
        + Nueva tienda
    </a>
</div>


<?php

$mensajes = [
    'creada' => ['success', 'La tienda se registró correctamente.'],
    'actualizada' => ['success', 'La tienda se actualizó correctamente.'],
    'eliminada' => ['success', 'La tienda se eliminó correctamente.'],
    'no_encontrada' => ['warning', 'La tienda solicitada no existe.'],
    'error' => ['danger', 'No se pudo completar la operación.']
];

$mensaje = $_GET['mensaje'] ?? '';

if (isset($mensajes[$mensaje])):
?>
    <div class="alert alert-<?= $mensajes[$mensaje][0] ?> alert-dismissible fade show">
        <?= htmlspecialchars($mensajes[$mensaje][1]) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>


<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>País</th>
                        <th>Teléfonos / Términos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($tiendas as $tienda): ?>
                        <tr>
                            <td><?= htmlspecialchars($tienda['id_tienda']) ?></td>
                            <td><?= htmlspecialchars($tienda['nombre_tienda']) ?></td>
                            <td><?= htmlspecialchars($tienda['direcc_tienda']) ?></td>
                            <td><?= htmlspecialchars($tienda['ciudad']) ?></td>
                            <td><?= htmlspecialchars($tienda['pais']) ?></td>
                            <td><?= htmlspecialchars($tienda['terminos']) ?></td>

                            <td>
                                <a href="editar.php?id=<?= urlencode($tienda['id_tienda']) ?>"
                                   class="btn btn-sm btn-warning">
                                    Editar
                                </a>

                                <form action="eliminar.php" method="POST" class="d-inline form-eliminar">

                                     <input type="hidden" name="csrf_token"
                                           value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

                                    <input type="hidden" name="id"
                                           value="<?= htmlspecialchars($tienda['id_tienda']) ?>">

                                    <button type="submit" class="btn btn-sm btn-danger">
                                         Eliminar
                                    </button>

                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($tiendas)): ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                No hay tiendas registradas.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
