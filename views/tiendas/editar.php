
<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../includes/security.php';

$database = new Database();
$db = $database->connect();

$tiendaModel = new Tienda($db);

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php?mensaje=no_encontrada');
    exit;
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_validate()) {
        http_response_code(403);
        exit('Solicitud no válida. Actualiza la página e inténtalo nuevamente.');
    }

    $datos = [
        'nombre_tienda' => trim($_POST['nombre_tienda'] ?? ''),
        'direcc_tienda' => trim($_POST['direcc_tienda'] ?? ''),
        'ciudad' => trim($_POST['ciudad'] ?? ''),
        'estado' => trim($_POST['estado'] ?? ''),
        'pais' => trim($_POST['pais'] ?? ''),
        'cod_postal' => trim($_POST['cod_postal'] ?? ''),
        'terminos' => trim($_POST['terminos'] ?? '')
    ];

    if ($datos['nombre_tienda'] === '') {
        $errores[] = 'El nombre de la tienda es obligatorio.';
    }

    if ($datos['pais'] === '' || strlen($datos['pais']) > 3) {
        $errores[] = 'El país es obligatorio y debe tener máximo 3 caracteres.';
    }

    if (!$errores) {
        try {
            $tiendaModel->update($id, $datos);

            header('Location: index.php?mensaje=actualizada');
            exit;

        } catch (PDOException $e) {
            $errores[] = 'No se pudo actualizar la tienda.';
        }
    }

    $tienda = array_merge($tienda, $datos);
}

$pageTitle = 'Editar tienda';
$currentPage = 'tiendas';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">
    <h2 class="fw-bold">Editar tienda</h2>
    <p class="text-muted">
        Modificando la tienda: <?= htmlspecialchars($tienda['nombre_tienda']) ?>
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <?php if ($errores): ?>
            <div class="alert alert-danger">
                <?php foreach ($errores as $error): ?>
                    <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Código</label>
                    <input type="text" class="form-control"
                           value="<?= htmlspecialchars($tienda['id_tienda']) ?>"
                           disabled>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="nombre_tienda"
                           class="form-control" maxlength="40" required
                           value="<?= htmlspecialchars($tienda['nombre_tienda']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda"
                           class="form-control" maxlength="40"
                           value="<?= htmlspecialchars($tienda['direcc_tienda']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad"
                           class="form-control" maxlength="15"
                           value="<?= htmlspecialchars($tienda['ciudad']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado"
                           class="form-control" maxlength="2"
                           value="<?= htmlspecialchars($tienda['estado']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">País *</label>
                    <input type="text" name="pais"
                           class="form-control" maxlength="3" required
                           value="<?= htmlspecialchars($tienda['pais']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Código postal</label>
                    <input type="text" name="cod_postal"
                           class="form-control" maxlength="5"
                           value="<?= htmlspecialchars($tienda['cod_postal']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Términos</label>
                    <input type="text" name="terminos"
                           class="form-control" maxlength="6"
                           value="<?= htmlspecialchars($tienda['terminos']) ?>">
                </div>

            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Guardar cambios
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
