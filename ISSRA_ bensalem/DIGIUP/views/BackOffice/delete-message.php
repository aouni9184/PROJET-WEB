<?php
require_once __DIR__ . '/../helpers.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verify();
try {
    (new MessageController())->deleteMessage((int)($_POST['id'] ?? 0));
    setFlash('Message supprimé.');
} catch (Throwable $e) {
    setFlash(errorText($e), 'error');
}
go('messages-liste.php');
