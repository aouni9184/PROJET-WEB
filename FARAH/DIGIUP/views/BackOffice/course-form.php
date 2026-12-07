<?php
require_once __DIR__ . '/../helpers.php';
$lc = new LearningItemController();
$sc = new SkillController();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? $lc->getById($id, 'course') : ['title' => '', 'level' => 'beginner', 'duration_hours' => '5', 'skill_id' => '', 'description' => ''];
if ($id && !$d) { http_response_code(404); exit('Cours introuvable'); }
$errors = []; $msg = '';

$skillOpts = [];
foreach ($sc->getAllSkills() as $s) $skillOpts[$s['id']] = $s['name'];
$levelOpts = array_combine(LearningItem::COURSE_LEVELS, array_map('label', LearningItem::COURSE_LEVELS));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $sid = (int)($_POST['skill_id'] ?? 0);
    $d = [
        'title' => trim($_POST['title'] ?? ''),
        'level' => trim($_POST['level'] ?? ''),
        'duration_hours' => trim($_POST['duration_hours'] ?? ''),
        'skill_id' => $sid,
        'description' => trim($_POST['description'] ?? ''),
    ];
    $errors = validateFields($_POST, [
        'title' => 'required|min:4|max:150',
        'level' => 'required|in:' . implode(',', LearningItem::COURSE_LEVELS),
        'duration_hours' => 'required|int|minval:1|maxval:500',
        'skill_id' => 'required|int|minval:1',
        'description' => 'required|min:15|max:2000',
    ]);
    if (!isset($errors['skill_id']) && !$sc->getSkillById($sid)) $errors['skill_id'] = 'Compétence invalide.';
    if (!$errors) {
        try {
            $obj = new LearningItem('course', $d['title'], $d['description'], $d['level'], (int)$d['duration_hours'], 0, $sid);
            if ($id) $lc->updateItem($obj, $id); else $lc->addItem($obj);
            setFlash('Enregistrement réussi.');
            go('courses-liste.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = $id ? 'Modifier cours' : 'Ajouter cours';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Carrières &amp; Learn</p>
    <h1><?= $id ? 'Modifier' : 'Ajouter' ?> — Cours</h1>
  </div>
  <a class="bo-btn bo-btn-ghost" href="courses-liste.php"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>
<?php alert($msg); ?>
<div class="bo-card bo-form-card">
  <div class="bo-card-head"><h2>Informations</h2></div>
  <div class="bo-card-body">
<form method="post" data-validate-form novalidate>
  <?php token(); ?>
  <?php field('title', 'Titre', $d, 'required|min:4|max:150', $errors); ?>
  <div class="row2">
    <?php selectField('level', 'Niveau', $levelOpts, $d['level'], 'required|in:' . implode(',', LearningItem::COURSE_LEVELS), $errors, false); ?>
    <?php field('duration_hours', 'Durée (heures)', $d, 'required|int|minval:1|maxval:500', $errors); ?>
  </div>
  <?php selectField('skill_id', 'Compétence', $skillOpts, $d['skill_id'], 'required|int|minval:1', $errors); ?>
  <?php textareaField('description', 'Description (15 caractères min)', $d, 'required|min:15|max:2000', $errors); ?>
  <div class="actions">
    <button class="bo-btn bo-btn-primary" type="submit"><i class="fas fa-save"></i> Enregistrer</button>
    <a class="bo-btn bo-btn-ghost" href="courses-liste.php">Annuler</a>
  </div>
</form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
