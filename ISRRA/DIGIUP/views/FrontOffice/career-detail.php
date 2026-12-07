<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$id = (int)($_GET['id'] ?? 0);
$c = (new CareerController())->getCareerById($id);
if (!$c) { http_response_code(404); exit('Métier introuvable'); }
$skills = (new SkillController())->getByCareer($id);
$lic = class_exists('LearningItemController') ? new LearningItemController() : null;
foreach ($skills as &$s) {
    $s['courses'] = $lic ? $lic->getBySkill((int)$s['id'], 'course') : [];
    $s['challenges'] = $lic ? $lic->getBySkill((int)$s['id'], 'challenge') : [];
}
unset($s);
$title = $c['title'];
require __DIR__ . '/includes/header.php';
?>
<p><a href="careers.php">← Retour aux métiers</a></p>
<article class="card">
  <?= badge($c['demand_level'], 'demand-' . $c['demand_level']) ?> <small class="muted">Niveau de demande : <?= e(label($c['demand_level'])) ?></small>
  <h1><?= e($c['title']) ?></h1>
  <p class="prose"><?= nl2br(e($c['description'])) ?></p>
</article>
<h2>Compétences nécessaires</h2>
<?php if (!$skills): ?><p class="muted">Aucune compétence associée pour le moment.</p><?php endif; ?>
<div class="grid g2">
<?php foreach ($skills as $s): ?>
  <article class="card">
    <h3><?= e($s['name']) ?></h3><p class="muted"><?= e($s['description']) ?></p>
    <?php foreach ($s['courses'] as $co): ?><p><a href="course-detail.php?id=<?= (int)$co['id'] ?>">Cours : <?= e($co['title']) ?></a></p><?php endforeach; ?>
    <?php foreach ($s['challenges'] as $ch): ?><p class="muted">Challenge : <?= e($ch['title']) ?> (+<?= (int)$ch['xp_points'] ?> XP)</p><?php endforeach; ?>
  </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
