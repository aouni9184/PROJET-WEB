<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$cid = (int)($_GET['career'] ?? 0);
$skills = (new SkillController())->getAllSkills($cid);
$careers = (new CareerController())->getAllCareers();
$lic = class_exists('LearningItemController') ? new LearningItemController() : null;
foreach ($skills as &$s) {
    $s['courses'] = $lic ? $lic->getBySkill((int)$s['id'], 'course') : [];
    $s['challenges'] = $lic ? $lic->getBySkill((int)$s['id'], 'challenge') : [];
}
unset($s);
$careerOpts = [];
foreach ($careers as $c) $careerOpts[$c['id']] = $c['title'];
$title = 'Compétences';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div><p class="eyebrow">{ Future Jobs Explorer }</p><h1>Compétences</h1></div>
  <a class="btn" href="careers.php">Voir les métiers</a>
</div>
<form class="filters panel" method="get">
  <?php selectField('career', 'Filtrer par métier', $careerOpts, (string)$cid, '', [], true); ?>
  <button class="btn" type="submit">Filtrer</button>
</form>
<?php if (!$skills): ?><p class="muted">Aucune compétence trouvée.</p><?php endif; ?>
<div class="grid">
<?php foreach ($skills as $s): ?>
  <article class="card">
    <?php if ($s['career_title']): ?><p class="cat" style="color:var(--c-careers)"><?= e($s['career_title']) ?></p><?php endif; ?>
    <h3><?= e($s['name']) ?></h3><p class="muted"><?= e($s['description']) ?></p>
    <?php foreach ($s['courses'] as $co): ?><p><a href="course-detail.php?id=<?= (int)$co['id'] ?>"><?= e($co['title']) ?></a></p><?php endforeach; ?>
    <?php if ($s['challenges']): ?><p class="muted"><?= count($s['challenges']) ?> challenge(s) disponible(s)</p><?php endif; ?>
  </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
