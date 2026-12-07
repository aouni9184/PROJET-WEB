<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$lic = new LearningItemController();
$lpc = new LearningProgressController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $cid = (int)($_POST['id'] ?? 0);
    $act = $_POST['action'] ?? '';
    if ($lic->getById($cid, 'course')) {
        if ($act === 'enroll') { $lpc->enroll(authId(), $cid); setFlash('Inscription au cours confirmée.'); }
        elseif ($act === 'unenroll') { $lpc->unenroll(authId(), $cid); setFlash('Désinscription effectuée.'); }
    }
    go('courses.php');
}

$level = trim((string)($_GET['level'] ?? ''));
$courses = $lic->getAllCourses($level);
$enrolled = $lpc->getEnrolledIds(authId());
$levelOpts = array_combine(LearningItem::COURSE_LEVELS, array_map('label', LearningItem::COURSE_LEVELS));
$title = 'Cours';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><div><p class="eyebrow">{ Learn & Grow }</p><h1>Cours</h1></div><a class="btn" href="challenges.php">Voir les challenges</a></div>
<form class="filters panel" method="get">
  <?php selectField('level', 'Niveau', $levelOpts, $level, '', [], true); ?>
  <button class="btn" type="submit">Filtrer</button>
</form>
<?php if (!$courses): ?><p class="muted">Aucun cours pour ce niveau.</p><?php endif; ?>
<div class="grid">
<?php foreach ($courses as $c): $on = in_array((int)$c['id'], $enrolled, true); ?>
  <article class="card">
    <p class="cat" style="color:var(--c-learn)"><?= e($c['skill_name']) ?></p>
    <h3><a href="course-detail.php?id=<?= (int)$c['id'] ?>"><?= e($c['title']) ?></a></h3>
    <p class="muted"><?= e(excerpt($c['description'])) ?></p>
    <div class="meta"><?= badge($c['level']) ?><span><?= (int)$c['duration_hours'] ?> h</span></div>
    <div class="actions">
      <?= $on
        ? postBtn('courses.php', ['action' => 'unenroll', 'id' => $c['id']], 'Se désinscrire', 'btn')
        : postBtn('courses.php', ['action' => 'enroll', 'id' => $c['id']], 'Suivre ce cours', 'btn btn-grad') ?>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
