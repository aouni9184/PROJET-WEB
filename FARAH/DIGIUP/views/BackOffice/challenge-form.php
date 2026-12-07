<?php
require_once __DIR__ . '/../helpers.php';
$lc = new LearningItemController();
$sc = new SkillController();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? $lc->getById($id, 'challenge') : ['title' => '', 'difficulty' => 'easy', 'xp_points' => '50', 'skill_id' => '', 'description' => ''];
if ($id && !$d) { http_response_code(404); exit('Challenge introuvable'); }
$errors = []; $msg = '';

$skillOpts = [];
foreach ($sc->getAllSkills() as $s) $skillOpts[$s['id']] = $s['name'];
$diffOpts = array_combine(LearningItem::CHALLENGE_DIFFICULTIES, array_map('label', LearningItem::CHALLENGE_DIFFICULTIES));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $sid = (int)($_POST['skill_id'] ?? 0);
    $d = [
        'title' => trim($_POST['title'] ?? ''),
        'difficulty' => trim($_POST['difficulty'] ?? ''),
        'xp_points' => trim($_POST['xp_points'] ?? ''),
        'skill_id' => $sid,
        'description' => trim($_POST['description'] ?? ''),
    ];
    $errors = validateFields($_POST, [
        'title' => 'required|min:4|max:150',
        'difficulty' => 'required|in:' . implode(',', LearningItem::CHALLENGE_DIFFICULTIES),
        'xp_points' => 'required|int|minval:10|maxval:5000',
        'skill_id' => 'required|int|minval:1',
        'description' => 'required|min:15|max:2000',
    ]);
    if (!isset($errors['skill_id']) && !$sc->getSkillById($sid)) $errors['skill_id'] = 'Compétence invalide.';
    if (!$errors) {
        try {
            $obj = new LearningItem('challenge', $d['title'], $d['description'], $d['difficulty'], 0, (int)$d['xp_points'], $sid);
            if ($id) $lc->updateItem($obj, $id); else $lc->addItem($obj);
            setFlash('Enregistrement réussi.');
            go('challenges-liste.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = $id ? 'Modifier challenge' : 'Ajouter challenge';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Carrières &amp; Learn</p>
    <h1><?= $id ? 'Modifier' : 'Ajouter' ?> — Challenge</h1>
  </div>
  <a class="bo-btn bo-btn-ghost" href="challenges-liste.php"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>
<?php alert($msg); ?>
<div class="bo-card bo-form-card">
  <div class="bo-card-head"><h2>Informations</h2></div>
  <div class="bo-card-body">
<form method="post" data-validate-form novalidate>
  <?php token(); ?>
  <?php field('title', 'Titre', $d, 'required|min:4|max:150', $errors); ?>
  <div class="row2">
    <?php selectField('difficulty', 'Difficulté', $diffOpts, $d['difficulty'], 'required|in:' . implode(',', LearningItem::CHALLENGE_DIFFICULTIES), $errors, false); ?>
    <?php field('xp_points', 'Points XP', $d, 'required|int|minval:10|maxval:5000', $errors); ?>
  </div>
  <?php selectField('skill_id', 'Compétence', $skillOpts, $d['skill_id'], 'required|int|minval:1', $errors); ?>
  <?php textareaField('description', 'Description (15 caractères min)', $d, 'required|min:15|max:2000', $errors); ?>
  <div class="actions">
    <button class="bo-btn bo-btn-primary" type="submit"><i class="fas fa-save"></i> Enregistrer</button>
    <a class="bo-btn bo-btn-ghost" href="challenges-liste.php">Annuler</a>
  </div>
</form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
