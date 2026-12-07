<?php
require_once __DIR__ . '/../helpers.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verify();
try {
    (new ProjectController())->deleteProject((int)($_POST['id'] ?? 0));
    setFlash('Projet supprimé.');
} catch (Throwable $e) {
    setFlash(errorText($e), 'error');
}
go('projects-liste.php');
