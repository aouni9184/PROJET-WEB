<?php
require_once __DIR__ . '/../helpers.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verify();
try {
    (new ServiceController())->deleteService((int)($_POST['id'] ?? 0));
    setFlash('Service supprimé.');
} catch (Throwable $e) {
    setFlash(errorText($e), 'error');
}
go('services-liste.php');
