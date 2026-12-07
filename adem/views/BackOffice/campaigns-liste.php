<?php
require_once __DIR__ . '/../helpers.php';
$cc = new CampaignController();
$q = trim((string)($_GET['q'] ?? ''));
$rows = $cc->getAllCampaigns();
if ($q !== '') $rows = array_values(array_filter($rows, fn($r) => stripos($r['title'] . ' ' . $r['brand_name'], $q) !== false));
$title = 'Campagnes';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Creator &amp; Messages</p>
    <h1>Campagnes</h1>
  </div>
  <a class="bo-btn bo-btn-primary" href="campaign-form.php"><i class="fas fa-plus"></i> Ajouter une campagne</a>
</div>
<form method="get" class="bo-filter-bar">
  <?php field('q', 'Rechercher', ['q' => $q]); ?>
  <button class="bo-btn bo-btn-ghost" type="submit"><i class="fas fa-search"></i> Rechercher</button>
</form>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Campagnes</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>Titre</th><th>Marque</th><th>Budget</th><th>Propositions</th><th>Statut</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['title']) ?></td>
      <td><?= e($r['brand_name']) ?></td>
      <td><?= e(money($r['budget'])) ?></td>
      <td><?= (int)$r['proposals'] ?></td>
      <td><?= badge($r['status']) ?></td>
      <td class="actions">
        <a class="bo-btn bo-btn-sm bo-btn-ghost" href="campaign-form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
        <?= postBtn('delete-campaign.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer cette campagne ?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
