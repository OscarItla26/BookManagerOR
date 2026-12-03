
<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../includes/security.php';

$database = new Database();
$db = $database->connect();

$tiendaModel = new Tienda($db);

$errores = [];

$datos = [
    'id_tienda' => '',
    'nombre_tienda' => '',
    'direcc_tienda' => '',
    'ciudad' => '',
    'estado' => '',
    'pais' => '',
    'cod_postal' => '',
    'terminos' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_validate()) {
        http_response_code(403);
        exit('Solicitud no válida. Actualiza la página e inténtalo nuevamente.');
    }

    foreach ($datos as $campo => $valor) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }

    if ($datos['id_tienda'] === '' || strlen($datos['id_tienda']) > 4) {
        $errores[] = 'El código es obligatorio y debe tener máximo 4 caracteres.';
    }

    if ($datos['nombre_tienda'] === '') {
        $errores[] = 'El nombre de la tienda es obligatorio.';
    }

    if ($datos['pais'] === '' || strlen($datos['pais']) > 3) {
        $errores[] = 'El país es obligatorio y debe tener máximo 3 caracteres.';
    }

    if (!$errores) {
        try {
            $tiendaModel->create($datos);

            header('Location: index.php?mensaje=creada');
            exit;

        } catch (PDOException $e) {
            $errores[] = 'No se pudo registrar la tienda. Verifica que el código no esté repetido.';
        }
    }
}

$pageTitle = 'Registrar tienda';
$currentPage = 'tiendas';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">
    <h2 class="fw-bold">Registrar nueva tienda</h2>
    <p class="text-muted">Completa los datos de la nueva tienda.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <?php if ($errores): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errores as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Código de tienda *</label>
                    <input type="text" name="id_tienda" maxlength="4"
                           class="form-control" required
                           value="<?= htmlspecialchars($datos['id_tienda']) ?>">
                </div>

                <div class="col-md-8">
                    <label class="form-label">Nombre de la tienda *</label>
                    <input type="text" name="nombre_tienda" maxlength="40"
                           class="form-control" required
                           value="<?= htmlspecialchars($datos['nombre_tienda']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda" maxlength="40"
                           class="form-control"
                           value="<?= htmlspecialchars($datos['direcc_tienda']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" maxlength="15"
                           class="form-control"
                           value="<?= htmlspecialchars($datos['ciudad']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado" maxlength="2"
                           class="form-control"
                           value="<?= htmlspecialchars($datos['estado']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">País *</label>
                    <input type="text" name="pais" maxlength="3"
                           class="form-control" required
                           value="<?= htmlspecialchars($datos['pais']) ?>">
                    <small class="text-muted">Código de país de máximo 3 caracteres.</small>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Código postal</label>
                    <input type="text" name="cod_postal" maxlength="5"
                           class="form-control"
                           value="<?= htmlspecialchars($datos['cod_postal']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Términos</label>
                    <input type="text" name="terminos" maxlength="6"
                           class="form-control"
                           value="<?= htmlspecialchars($datos['terminos']) ?>">
                </div>

            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Guardar tienda
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
