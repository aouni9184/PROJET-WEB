<?php
require_once __DIR__ . '/../helpers.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verify();
$id = (int)($_POST['id'] ?? 0);
if ($id === authId()) {
    setFlash('Vous ne pouvez pas supprimer votre propre compte.', 'error');
} else {
    try {
        (new UserController())->deleteUser($id);
        setFlash('Utilisateur supprimé.');
    } catch (Throwable $e) {
        setFlash(errorText($e), 'error');
    }
}
go('users-liste.php');
