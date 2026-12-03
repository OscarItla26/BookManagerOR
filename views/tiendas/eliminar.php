
<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../includes/security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!csrf_validate()) {
    http_response_code(403);
    exit('Solicitud no válida. Actualiza la página e inténtalo nuevamente.');
}

$database = new Database();
$db = $database->connect();

$tiendaModel = new Tienda($db);

$id = trim($_POST['id'] ?? '');

if ($id === '') {
    header('Location: index.php?mensaje=error');
    exit;
}

try {
    $tienda = $tiendaModel->getById($id);

    if (!$tienda) {
        header('Location: index.php?mensaje=no_encontrada');
        exit;
    }

    $tiendaModel->delete($id);

    header('Location: index.php?mensaje=eliminada');
    exit;

} catch (PDOException $e) {
    header('Location: index.php?mensaje=error');
    exit;
}
