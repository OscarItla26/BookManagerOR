
<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../includes/security.php';

$database = new Database();
$db = $database->connect();

$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$pageTitle = 'Gestión de títulos';
$currentPage = 'titulos';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Gestión de títulos</h2>
        <p class="text-muted mb-0">Administra el catálogo de libros.</p>
    </div>

    <a href="crear.php" class="btn btn-primary">
        + Nuevo título
    </a>
</div>

<?php
$mensajes = [
    'creado' => ['success', 'El título se registró correctamente.'],
    'actualizado' => ['success', 'El título se actualizó correctamente.'],
    'eliminado' => ['success', 'El título se eliminó correctamente.'],
    'no_encontrado' => ['warning', 'El título solicitado no existe.'],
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
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Publicador</th>
                        <th>Precio</th>
                        <th>Fecha de publicación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($titulos as $titulo): ?>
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

                            <td>
                                <?= $titulo['fecha_pub']
                                    ? htmlspecialchars(date('d/m/Y', strtotime($titulo['fecha_pub'])))
                                    : 'No disponible' ?>
                            </td>

                            <td>
                                <a href="editar.php?id=<?= urlencode($titulo['id_titulo']) ?>"
                                   class="btn btn-sm btn-warning">
                                    Editar
                                </a>

                                <form action="eliminar.php" method="POST"
                                   class="d-inline form-eliminar">

                                   <input type="hidden" name="csrf_token"
                                         value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

                                    <input type="hidden" name="id"
                                           value="<?= htmlspecialchars($titulo['id_titulo']) ?>">

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($titulos)): ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                No hay títulos registrados.
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
