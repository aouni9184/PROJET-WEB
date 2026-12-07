<?php
require_once __DIR__ . '/../helpers.php';
$cc = new CareerController();
$q = trim((string)($_GET['q'] ?? ''));
$rows = $cc->getAllCareers($q);
$title = 'Métiers';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Carrières &amp; Learn</p>
    <h1>Métiers</h1>
  </div>
  <a class="bo-btn bo-btn-primary" href="career-form.php"><i class="fas fa-plus"></i> Ajouter un métier</a>
</div>
<form method="get" class="bo-filter-bar">
  <?php field('q', 'Rechercher', ['q' => $q]); ?>
  <button class="bo-btn bo-btn-ghost" type="submit"><i class="fas fa-search"></i> Rechercher</button>
</form>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Métiers</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>Titre</th><th>Demande</th><th>Compétences</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['title']) ?></td>
      <td><?= badge($r['demand_level'], 'demand-' . $r['demand_level']) ?></td>
      <td><?= (int)$r['skill_count'] ?></td>
      <td class="actions">
        <a class="bo-btn bo-btn-sm bo-btn-ghost" href="career-form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
        <?= postBtn('delete-career.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer ce métier ?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
