<?php
require_once __DIR__ . '/../helpers.php';
$sc = new ServiceController();
$q = trim((string)($_GET['q'] ?? ''));
$rows = $sc->getAllServices($q);
$title = 'Services';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Utilisateurs &amp; Freelance</p>
    <h1>Services</h1>
  </div>
  <a class="bo-btn bo-btn-primary" href="service-form.php"><i class="fas fa-plus"></i> Ajouter un service</a>
</div>
<form method="get" class="bo-filter-bar">
  <?php field('q', 'Rechercher', ['q' => $q]); ?>
  <button class="bo-btn bo-btn-ghost" type="submit"><i class="fas fa-search"></i> Rechercher</button>
</form>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Services</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>Titre</th><th>Catégorie</th><th>Freelancer</th><th>Prix</th><th>Date</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['title']) ?></td>
      <td><?= e($r['category']) ?></td>
      <td><?= e($r['freelancer_name']) ?></td>
      <td><?= e(money($r['price'])) ?></td>
      <td><?= e(fmtDate($r['created_at'])) ?></td>
      <td class="actions">
        <a class="bo-btn bo-btn-sm bo-btn-ghost" href="service-form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
        <?= postBtn('delete-service.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer ce service ?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
