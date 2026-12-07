<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$id = (int)($_GET['id'] ?? 0);
$lic = new LearningItemController();
$lpc = new LearningProgressController();
$c = $lic->getById($id, 'course');
if (!$c) { http_response_code(404); exit('Cours introuvable'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $act = $_POST['action'] ?? '';
    if ($act === 'enroll') { $lpc->enroll(authId(), $id); setFlash('Vous suivez maintenant « ' . $c['title'] . ' ».'); }
    elseif ($act === 'unenroll') { $lpc->unenroll(authId(), $id); setFlash('Désinscription effectuée.'); }
    go('course-detail.php?id=' . $id);
}

$enrolled = in_array($id, $lpc->getEnrolledIds(authId()), true);
$title = $c['title'];
require __DIR__ . '/includes/header.php';
?>
<p><a href="courses.php">← Retour aux cours</a></p>
<article class="card">
  <p class="cat" style="color:var(--c-learn)"><?= e($c['skill_name']) ?></p>
  <h1><?= e($c['title']) ?></h1>
  <p class="meta"><?= badge($c['level']) ?><span>Durée : <?= (int)$c['duration_hours'] ?> heures</span></p>
  <p class="prose"><?= nl2br(e($c['description'])) ?></p>
  <div class="actions">
    <?= $enrolled
      ? postBtn('course-detail.php?id=' . $id, ['action' => 'unenroll'], 'Se désinscrire', 'btn')
      : postBtn('course-detail.php?id=' . $id, ['action' => 'enroll'], 'Suivre ce cours', 'btn btn-grad') ?>
  </div>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
