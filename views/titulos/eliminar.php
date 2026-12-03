
<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Titulo.php';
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

$tituloModel = new Titulo($db);

$id = trim($_POST['id'] ?? '');

if ($id === '') {
    header('Location: index.php?mensaje=error');
    exit;
}

try {
    $titulo = $tituloModel->getById($id);

    if (!$titulo) {
        header('Location: index.php?mensaje=no_encontrado');
        exit;
    }

    $tituloModel->delete($id);

    header('Location: index.php?mensaje=eliminado');
    exit;

} catch (PDOException $e) {
    header('Location: index.php?mensaje=error');
    exit;
}
