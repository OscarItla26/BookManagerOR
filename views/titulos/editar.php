
<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../includes/security.php';

$database = new Database();
$db = $database->connect();

$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

$titulo = $tituloModel->getById($id);

if (!$titulo) {
    header('Location: index.php?mensaje=no_encontrado');
    exit;
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_validate()) {
        http_response_code(403);
        exit('Solicitud no válida. Actualiza la página e inténtalo nuevamente.');
    }

    $datos = [
        'titulo' => trim($_POST['titulo'] ?? ''),
        'tipo' => trim($_POST['tipo'] ?? ''),
        'id_pub' => trim($_POST['id_pub'] ?? ''),
        'precio' => trim($_POST['precio'] ?? ''),
        'avance' => trim($_POST['avance'] ?? ''),
        'total_ventas' => trim($_POST['total_ventas'] ?? ''),
        'notas' => trim($_POST['notas'] ?? ''),
        'fecha_pub' => trim($_POST['fecha_pub'] ?? ''),
        'contrato' => trim($_POST['contrato'] ?? '0')
    ];

    if ($datos['titulo'] === '') {
        $errores[] = 'El título es obligatorio.';
    }

    if ($datos['tipo'] === '' || strlen($datos['tipo']) > 15) {
        $errores[] = 'El tipo es obligatorio y debe tener máximo 15 caracteres.';
    }

    if ($datos['id_pub'] === '') {
        $errores[] = 'Debes seleccionar un publicador.';
    } elseif (!$tituloModel->publicadorExiste($datos['id_pub'])) {
        $errores[] = 'El publicador seleccionado no existe.';
    }

    if ($datos['precio'] !== '' && (!is_numeric($datos['precio']) || $datos['precio'] < 0)) {
        $errores[] = 'El precio debe ser un número igual o mayor que cero.';
    }

    if ($datos['avance'] !== '' && !is_numeric($datos['avance'])) {
        $errores[] = 'El avance debe ser numérico.';
    }

    if ($datos['total_ventas'] !== '' &&
        filter_var($datos['total_ventas'], FILTER_VALIDATE_INT) === false) {
        $errores[] = 'El total de ventas debe ser un número entero.';
    }

    if ($datos['fecha_pub'] === '') {
        $errores[] = 'La fecha de publicación es obligatoria.';
    }

    if (!in_array($datos['contrato'], ['0', '1'], true)) {
        $errores[] = 'El valor del contrato no es válido.';
    }

    if (!$errores) {
        try {
            $datos['precio'] = $datos['precio'] === '' ? null : $datos['precio'];
            $datos['avance'] = $datos['avance'] === '' ? null : $datos['avance'];
            $datos['total_ventas'] = $datos['total_ventas'] === '' ? null : $datos['total_ventas'];
            $datos['notas'] = $datos['notas'] === '' ? null : $datos['notas'];
            $datos['fecha_pub'] .= ' 00:00:00';

            $tituloModel->update($id, $datos);

            header('Location: index.php?mensaje=actualizado');
            exit;

        } catch (PDOException $e) {
            $errores[] = 'No se pudo actualizar el título. Verifica los datos ingresados.';
        }
    }

    $titulo = array_merge($titulo, $datos);
}

$pageTitle = 'Editar título';
$currentPage = 'titulos';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">
    <h2 class="fw-bold">Editar título</h2>
    <p class="text-muted">
        Modificando: <?= htmlspecialchars($titulo['titulo']) ?>
    </p>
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
                    <label class="form-label">Código</label>
                    <input type="text" class="form-control"
                           value="<?= htmlspecialchars($titulo['id_titulo']) ?>"
                           disabled>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Nombre del título *</label>
                    <input type="text" name="titulo" maxlength="60"
                           class="form-control" required
                           value="<?= htmlspecialchars($titulo['titulo']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tipo *</label>
                    <input type="text" name="tipo" maxlength="15"
                           class="form-control" required
                           value="<?= htmlspecialchars($titulo['tipo']) ?>">
                </div>

                <div class="col-md-8">
                    <label class="form-label">Publicador *</label>
                    <select name="id_pub" class="form-select" required>
                        <option value="">Selecciona un publicador</option>

                        <?php foreach ($publicadores as $publicador): ?>
                            <option value="<?= htmlspecialchars($publicador['id_pub']) ?>"
                                <?= $titulo['id_pub'] === $publicador['id_pub'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($publicador['nombre_pub']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Precio</label>
                    <input type="number" name="precio" step="0.01" min="0"
                           class="form-control"
                           value="<?= htmlspecialchars((string) ($titulo['precio'] ?? '')) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Avance</label>
                    <input type="number" name="avance" step="0.01"
                           class="form-control"
                           value="<?= htmlspecialchars((string) ($titulo['avance'] ?? '')) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Total de ventas</label>
                    <input type="number" name="total_ventas" step="1"
                           class="form-control"
                           value="<?= htmlspecialchars((string) ($titulo['total_ventas'] ?? '')) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Fecha de publicación *</label>
                    <input type="date" name="fecha_pub" class="form-control"
                           required
                           value="<?= htmlspecialchars(substr($titulo['fecha_pub'], 0, 10)) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select">
                        <option value="0" <?= (string) $titulo['contrato'] === '0' ? 'selected' : '' ?>>No</option>
                        <option value="1" <?= (string) $titulo['contrato'] === '1' ? 'selected' : '' ?>>Sí</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" maxlength="255"
                              class="form-control" rows="3"><?= htmlspecialchars($titulo['notas'] ?? '') ?></textarea>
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
