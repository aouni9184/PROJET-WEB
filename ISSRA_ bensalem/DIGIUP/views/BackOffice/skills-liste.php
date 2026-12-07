<?php
require_once __DIR__ . '/../helpers.php';
$sc = new SkillController();
$rows = $sc->getAllSkills();
$title = 'Compétences';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Carrières &amp; Learn</p>
    <h1>Compétences</h1>
  </div>
  <a class="bo-btn bo-btn-primary" href="skill-form.php"><i class="fas fa-plus"></i> Ajouter une compétence</a>
</div>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Compétences</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>Nom</th><th>Métier associé</th><th>Description</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['name']) ?></td>
      <td><?= e($r['career_title'] ?? '-') ?></td>
      <td><?= e(excerpt($r['description'], 70)) ?></td>
      <td class="actions">
        <a class="bo-btn bo-btn-sm bo-btn-ghost" href="skill-form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
        <?= postBtn('delete-skill.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer cette compétence ?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
