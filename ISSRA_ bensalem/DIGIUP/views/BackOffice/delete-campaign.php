<?php
require_once __DIR__ . '/../helpers.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
verify();
try {
    (new CampaignController())->deleteCampaign((int)($_POST['id'] ?? 0));
    setFlash('Campagne supprimée.');
} catch (Throwable $e) {
    setFlash(errorText($e), 'error');
}
go('campaigns-liste.php');
