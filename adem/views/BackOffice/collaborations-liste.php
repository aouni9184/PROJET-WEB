<?php
require_once __DIR__ . '/../helpers.php';
$xc = new CollaborationController();
$rows = $xc->getAllCollaborations();
$title = 'Collaborations';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Creator &amp; Messages</p>
    <h1>Collaborations</h1>
  </div>
  <a class="bo-btn bo-btn-primary" href="collaboration-form.php"><i class="fas fa-plus"></i> Ajouter une collaboration</a>
</div>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Collaborations</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>Campagne</th><th>Marque</th><th>Créateur</th><th>Tarif</th><th>Statut</th><th>Paiement</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['campaign_title']) ?></td>
      <td><?= e($r['brand_name']) ?></td>
      <td><?= e($r['creator_name']) ?></td>
      <td><?= e(money($r['price'])) ?></td>
      <td><?= badge($r['status']) ?></td>
      <td><?= badge($r['payment_status']) ?></td>
      <td class="actions">
        <a class="bo-btn bo-btn-sm bo-btn-ghost" href="collaboration-form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
        <?= postBtn('delete-collaboration.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer cette collaboration ?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
