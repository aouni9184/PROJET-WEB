<?php
require_once __DIR__ . '/../helpers.php';
$cc = new CampaignController();
$uc = new UserController();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? $cc->getCampaignById($id) : ['title' => '', 'budget' => '', 'status' => 'open', 'description' => '', 'brand_id' => authId()];
if ($id && !$d) { http_response_code(404); exit('Campagne introuvable'); }
$errors = []; $msg = '';

$userOpts = [];
foreach ($uc->getAllUsers() as $u) $userOpts[$u['id']] = $u['name'] . ' (' . label($u['role']) . ')';
$statusOpts = array_combine(Campaign::STATUSES, array_map('label', Campaign::STATUSES));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $d = [
        'title' => trim($_POST['title'] ?? ''),
        'budget' => trim($_POST['budget'] ?? ''),
        'status' => trim($_POST['status'] ?? 'open'),
        'description' => trim($_POST['description'] ?? ''),
        'brand_id' => (int)($_POST['brand_id'] ?? ($d['brand_id'] ?? authId())),
    ];
    $errors = validateFields($_POST, [
        'title' => 'required|min:5|max:150',
        'budget' => 'required|numeric|minval:0',
        'status' => 'required|in:' . implode(',', Campaign::STATUSES),
        'description' => 'required|min:20|max:3000',
        'brand_id' => 'required|int|minval:1',
    ]);
    if (!$errors) {
        try {
            $obj = new Campaign($d['title'], $d['description'], (float)$d['budget'], (int)$d['brand_id'], $d['status']);
            if ($id) $cc->updateCampaign($obj, $id); else $cc->addCampaign($obj);
            setFlash('Enregistrement réussi.');
            go('campaigns-liste.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = $id ? 'Modifier campagne' : 'Ajouter campagne';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Creator &amp; Messages</p>
    <h1><?= $id ? 'Modifier' : 'Ajouter' ?> — Campagne</h1>
  </div>
  <a class="bo-btn bo-btn-ghost" href="campaigns-liste.php"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>
<?php alert($msg); ?>
<div class="bo-card bo-form-card">
  <div class="bo-card-head"><h2>Informations</h2></div>
  <div class="bo-card-body">
<form method="post" data-validate-form novalidate>
  <?php token(); ?>
  <?php field('title', 'Titre', $d, 'required|min:5|max:150', $errors); ?>
  <?php field('budget', 'Budget (TND)', $d, 'required|numeric|minval:0', $errors); ?>
  <?php selectField('status', 'Statut', $statusOpts, $d['status'], 'required|in:' . implode(',', Campaign::STATUSES), $errors, false); ?>
  <?php if (!$id) selectField('brand_id', 'Marque / Client', $userOpts, $d['brand_id'], 'required|int|minval:1', $errors, false); else { ?><input type="hidden" name="brand_id" value="<?= (int)$d['brand_id'] ?>"><?php } ?>
  <?php textareaField('description', 'Description (20 caractères min)', $d, 'required|min:20|max:3000', $errors); ?>
  <div class="actions">
    <button class="bo-btn bo-btn-primary" type="submit"><i class="fas fa-save"></i> Enregistrer</button>
    <a class="bo-btn bo-btn-ghost" href="campaigns-liste.php">Annuler</a>
  </div>
</form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
