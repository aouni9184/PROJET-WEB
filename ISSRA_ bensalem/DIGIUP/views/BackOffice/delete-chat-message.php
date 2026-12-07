<?php
require_once __DIR__ . '/../helpers.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verify();
try {
    (new ChatMessageController())->deleteChatMessage((int)($_POST['id'] ?? 0));
    setFlash('Message IA supprimé.');
} catch (Throwable $e) {
    setFlash(errorText($e), 'error');
}
go('chat-messages-liste.php');
