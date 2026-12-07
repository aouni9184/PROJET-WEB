<?php
require_once __DIR__ . '/../helpers.php';
$xc = new CollaborationController();
$cc = new CampaignController();
$uc = new UserController();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? $xc->getCollaborationById($id) : ['campaign_id' => '', 'creator_id' => '', 'price' => '', 'status' => 'pending', 'payment_status' => 'unpaid', 'proposal' => ''];
if ($id && !$d) { http_response_code(404); exit('Collaboration introuvable'); }
$errors = []; $msg = '';

$campOpts = [];
foreach ($cc->getAllCampaigns() as $c) $campOpts[$c['id']] = $c['title'];
$creatorOpts = [];
foreach ($uc->getAllUsers() as $u) $creatorOpts[$u['id']] = $u['name'] . ' (' . label($u['role']) . ')';
$statusOpts = array_combine(Collaboration::STATUSES, array_map('label', Collaboration::STATUSES));
$payOpts = array_combine(Collaboration::PAYMENTS, array_map('label', Collaboration::PAYMENTS));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $d = [
        'campaign_id' => (int)($_POST['campaign_id'] ?? ($d['campaign_id'] ?? 0)),
        'creator_id' => (int)($_POST['creator_id'] ?? ($d['creator_id'] ?? 0)),
        'price' => trim($_POST['price'] ?? ''),
        'status' => trim($_POST['status'] ?? 'pending'),
        'payment_status' => trim($_POST['payment_status'] ?? 'unpaid'),
        'proposal' => trim($_POST['proposal'] ?? ''),
    ];
    $errors = validateFields($_POST, [
        'campaign_id' => 'required|int|minval:1',
        'creator_id' => 'required|int|minval:1',
        'price' => 'required|numeric|minval:0',
        'status' => 'required|in:' . implode(',', Collaboration::STATUSES),
        'payment_status' => 'required|in:' . implode(',', Collaboration::PAYMENTS),
        'proposal' => 'required|min:20|max:2000',
    ]);
    if (!$id && !$errors && $xc->exists($d['campaign_id'], $d['creator_id'])) {
        $errors['creator_id'] = 'Ce créateur a déjà une collaboration sur cette campagne.';
    }
    if (!$errors) {
        try {
            $obj = new Collaboration($d['campaign_id'], $d['creator_id'], $d['proposal'], (float)$d['price'], $d['status'], $d['payment_status']);
            if ($id) $xc->updateCollaboration($obj, $id); else $xc->addCollaboration($obj);
            setFlash('Enregistrement réussi.');
            go('collaborations-liste.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = $id ? 'Modifier collaboration' : 'Ajouter collaboration';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Creator &amp; Messages</p>
    <h1><?= $id ? 'Modifier' : 'Ajouter' ?> — Collaboration</h1>
  </div>
  <a class="bo-btn bo-btn-ghost" href="collaborations-liste.php"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>
<?php alert($msg); ?>
<div class="bo-card bo-form-card">
  <div class="bo-card-head"><h2>Informations</h2></div>
  <div class="bo-card-body">
<form method="post" data-validate-form novalidate>
  <?php token(); ?>
  <?php if (!$id): ?>
    <?php selectField('campaign_id', 'Campagne', $campOpts, $d['campaign_id'], 'required|int|minval:1', $errors); ?>
    <?php selectField('creator_id', 'Créateur', $creatorOpts, $d['creator_id'], 'required|int|minval:1', $errors); ?>
  <?php else: ?>
    <input type="hidden" name="campaign_id" value="<?= (int)$d['campaign_id'] ?>">
    <input type="hidden" name="creator_id" value="<?= (int)$d['creator_id'] ?>">
  <?php endif; ?>
  <?php field('price', 'Tarif (TND)', $d, 'required|numeric|minval:0', $errors); ?>
  <?php selectField('status', 'Statut', $statusOpts, $d['status'], 'required|in:' . implode(',', Collaboration::STATUSES), $errors, false); ?>
  <?php selectField('payment_status', 'Paiement', $payOpts, $d['payment_status'], 'required|in:' . implode(',', Collaboration::PAYMENTS), $errors, false); ?>
  <?php textareaField('proposal', 'Proposition (20 caractères min)', $d, 'required|min:20|max:2000', $errors); ?>
  <div class="actions">
    <button class="bo-btn bo-btn-primary" type="submit"><i class="fas fa-save"></i> Enregistrer</button>
    <a class="bo-btn bo-btn-ghost" href="collaborations-liste.php">Annuler</a>
  </div>
</form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
