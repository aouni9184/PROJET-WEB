<?php
require_once __DIR__ . '/../helpers.php';
$pc = new ProjectController();
$q = trim((string)($_GET['q'] ?? ''));
$rows = $pc->getAllProjects();
if ($q !== '') $rows = array_values(array_filter($rows, fn($r) => stripos($r['title'] . ' ' . $r['client_name'] . ' ' . $r['status'], $q) !== false));
$title = 'Projets';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Utilisateurs &amp; Freelance</p>
    <h1>Projets</h1>
  </div>
  <a class="bo-btn bo-btn-primary" href="project-form.php"><i class="fas fa-plus"></i> Ajouter un projet</a>
</div>
<form method="get" class="bo-filter-bar">
  <?php field('q', 'Rechercher', ['q' => $q]); ?>
  <button class="bo-btn bo-btn-ghost" type="submit"><i class="fas fa-search"></i> Rechercher</button>
</form>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Projets</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>Titre</th><th>Client</th><th>Freelancer</th><th>Budget</th><th>Statut</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['title']) ?></td>
      <td><?= e($r['client_name']) ?></td>
      <td><?= e($r['freelancer_name'] ?? '-') ?></td>
      <td><?= e(money($r['budget_min'])) ?> – <?= e(money($r['budget_max'])) ?></td>
      <td><?= badge($r['status']) ?></td>
      <td class="actions">
        <a class="bo-btn bo-btn-sm bo-btn-ghost" href="project-form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
        <?= postBtn('delete-project.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer ce projet ?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
