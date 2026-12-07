<?php
require_once __DIR__ . '/../helpers.php';
$lc = new LearningItemController();
$rows = $lc->getAllCourses();
$title = 'Cours';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Carrières &amp; Learn</p>
    <h1>Cours</h1>
  </div>
  <a class="bo-btn bo-btn-primary" href="course-form.php"><i class="fas fa-plus"></i> Ajouter un cours</a>
</div>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Cours</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>Titre</th><th>Compétence</th><th>Niveau</th><th>Durée</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['title']) ?></td>
      <td><?= e($r['skill_name']) ?></td>
      <td><?= badge($r['level']) ?></td>
      <td><?= (int)$r['duration_hours'] ?> h</td>
      <td class="actions">
        <a class="bo-btn bo-btn-sm bo-btn-ghost" href="course-form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
        <?= postBtn('delete-course.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer ce cours ?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
