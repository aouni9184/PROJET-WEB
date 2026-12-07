<?php
require_once __DIR__ . '/../helpers.php';
$lc = new LearningItemController();
$rows = $lc->getAllChallenges();
$title = 'Challenges';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Carrières &amp; Learn</p>
    <h1>Challenges</h1>
  </div>
  <a class="bo-btn bo-btn-primary" href="challenge-form.php"><i class="fas fa-plus"></i> Ajouter un challenge</a>
</div>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Challenges</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>Titre</th><th>Compétence</th><th>Difficulté</th><th>Points XP</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['title']) ?></td>
      <td><?= e($r['skill_name']) ?></td>
      <td><?= badge($r['difficulty']) ?></td>
      <td>+<?= (int)$r['xp_points'] ?> XP</td>
      <td class="actions">
        <a class="bo-btn bo-btn-sm bo-btn-ghost" href="challenge-form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
        <?= postBtn('delete-challenge.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer ce challenge ?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
