<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$xc = new CollaborationController();
$editErr = []; $editOld = []; $editId = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $act = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $x = $xc->getCollaborationById($id);
    if ($x) {
        $isBrand = isRole('admin') || (int)$x['brand_id'] === authId();
        $isCreatorPending = isRole('admin') || ((int)$x['creator_id'] === authId() && $x['status'] === 'pending');
        if ($act === 'setStatus' && $isBrand && in_array($_POST['status'] ?? '', ['accepted', 'rejected', 'completed'], true)) {
            $xc->setStatus($id, $_POST['status']); setFlash('Statut mis à jour.'); go('collaborations.php');
        } elseif ($act === 'setPayment' && $isBrand && in_array($_POST['payment_status'] ?? '', Collaboration::PAYMENTS, true) && in_array($x['status'], ['accepted', 'completed'], true)) {
            $xc->setPayment($id, $_POST['payment_status']); setFlash('Paiement mis à jour.'); go('collaborations.php');
        } elseif ($act === 'update' && $isCreatorPending) {
            $editId = $id;
            $editOld = ['price' => trim($_POST['price'] ?? ''), 'proposal' => trim($_POST['proposal'] ?? '')];
            $editErr = validateFields($_POST, ['price' => 'required|numeric|minval:0', 'proposal' => 'required|min:20|max:2000']);
            if (!$editErr) {
                $xc->updateCollaboration(new Collaboration((int)$x['campaign_id'], (int)$x['creator_id'], $editOld['proposal'], (float)$editOld['price'], $x['status'], $x['payment_status']), $id);
                setFlash('Proposition modifiée.'); go('collaborations.php');
            }
        } elseif ($act === 'delete' && ($isBrand || $isCreatorPending)) {
            $xc->deleteCollaboration($id); setFlash('Collaboration supprimée.'); go('collaborations.php');
        }
    }
}

$list = match (authRole()) {
    'admin' => $xc->getAllCollaborations(),
    'client' => $xc->getForBrand(authId()),
    'creator' => $xc->getForCreator(authId()),
    default => [],
};
$title = 'Collaborations';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><div><p class="eyebrow">{ Creator Economy }</p><h1>Collaborations</h1></div></div>
<?php if (!$list): ?><p class="muted">Aucune collaboration pour le moment. <a href="campaigns.php">Voir les campagnes</a></p><?php endif; ?>
<?php foreach ($list as $x):
  $manage = isRole('admin') || (int)$x['brand_id'] === authId();
  $canEdit = isRole('admin') || ((int)$x['creator_id'] === authId() && $x['status'] === 'pending');
  $isEd = ($editId === (int)$x['id'] && $editErr);
  $v = $isEd ? $editOld : $x;
?>
  <article class="card">
    <div class="meta"><h3><?= e($x['campaign_title']) ?></h3><span><?= badge($x['status']) ?> <?= badge($x['payment_status']) ?></span></div>
    <p class="meta"><span>Marque : <?= e($x['brand_name']) ?></span><span>Créateur : <?= e($x['creator_name']) ?></span><strong><?= e(money($x['price'])) ?></strong></p>
    <p class="prose"><?= nl2br(e($x['proposal'])) ?></p>
    <div class="actions">
      <?php if ($manage): ?>
        <?php if ($x['status'] === 'pending'): ?>
          <?= postBtn('collaborations.php', ['action' => 'setStatus', 'id' => $x['id'], 'status' => 'accepted'], 'Accepter', 'btn btn-grad') ?>
          <?= postBtn('collaborations.php', ['action' => 'setStatus', 'id' => $x['id'], 'status' => 'rejected'], 'Refuser', 'btn danger') ?>
        <?php elseif ($x['status'] === 'accepted'): ?>
          <?= postBtn('collaborations.php', ['action' => 'setStatus', 'id' => $x['id'], 'status' => 'completed'], 'Marquer terminée', 'btn') ?>
        <?php endif; ?>
        <?php if (in_array($x['status'], ['accepted', 'completed'], true)): ?>
          <?= postBtn('collaborations.php', ['action' => 'setPayment', 'id' => $x['id'], 'payment_status' => $x['payment_status'] === 'paid' ? 'unpaid' : 'paid'], $x['payment_status'] === 'paid' ? 'Marquer non payé' : 'Marquer payé', 'btn') ?>
        <?php endif; ?>
      <?php endif; ?>
      <?php if ($manage || $canEdit): ?>
        <?= postBtn('collaborations.php', ['action' => 'delete', 'id' => $x['id']], 'Supprimer', 'btn danger', 'Supprimer cette collaboration ?') ?>
      <?php endif; ?>
    </div>
    <?php if ($canEdit): ?>
      <details class="mt" <?= $isEd ? 'open' : '' ?>>
        <summary class="btn">Modifier ma proposition</summary>
        <form method="post" data-validate-form novalidate class="mt">
          <?php token(); ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
          <?php field('price', 'Tarif (TND)', $v, 'required|numeric|minval:0', $isEd ? $editErr : []); ?>
          <?php textareaField('proposal', 'Proposition (20 caractères min)', $v, 'required|min:20|max:2000', $isEd ? $editErr : [], 3); ?>
          <button class="btn btn-grad" type="submit">Enregistrer</button>
        </form>
      </details>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
