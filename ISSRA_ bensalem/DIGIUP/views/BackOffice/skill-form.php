<?php
require_once __DIR__ . '/../helpers.php';
$sc = new SkillController();
$cc = new CareerController();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? $sc->getSkillById($id) : ['name' => '', 'description' => '', 'career_id' => ''];
if ($id && !$d) { http_response_code(404); exit('Compétence introuvable'); }
$errors = []; $msg = '';
$careerOpts = ['0' => 'Aucun métier'];
foreach ($cc->getAllCareers() as $c) $careerOpts[$c['id']] = $c['title'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $cid = (int)($_POST['career_id'] ?? 0);
    $d = ['name' => trim($_POST['name'] ?? ''), 'description' => trim($_POST['description'] ?? ''), 'career_id' => $cid];
    $errors = validateFields($_POST, ['name' => 'required|min:2|max:100', 'description' => 'required|min:5|max:255']);
    if ($cid > 0 && !$cc->getCareerById($cid)) $errors['career_id'] = 'Métier invalide.';
    if (!$errors) {
        try {
            $obj = new Skill($d['name'], $d['description'], $cid > 0 ? $cid : null);
            if ($id) $sc->updateSkill($obj, $id); else $sc->addSkill($obj);
            setFlash('Enregistrement réussi.');
            go('skills-liste.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = $id ? 'Modifier compétence' : 'Ajouter compétence';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Carrières &amp; Learn</p>
    <h1><?= $id ? 'Modifier' : 'Ajouter' ?> — Compétence</h1>
  </div>
  <a class="bo-btn bo-btn-ghost" href="skills-liste.php"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>
<?php alert($msg); ?>
<div class="bo-card bo-form-card">
  <div class="bo-card-head"><h2>Informations</h2></div>
  <div class="bo-card-body">
<form method="post" data-validate-form novalidate>
  <?php token(); ?>
  <?php field('name', 'Nom', $d, 'required|min:2|max:100', $errors); ?>
  <?php selectField('career_id', 'Métier associé', $careerOpts, (string)($d['career_id'] ?? '0'), '', $errors, false); ?>
  <?php textareaField('description', 'Description (5 caractères min)', $d, 'required|min:5|max:255', $errors, 3); ?>
  <div class="actions">
    <button class="bo-btn bo-btn-primary" type="submit"><i class="fas fa-save"></i> Enregistrer</button>
    <a class="bo-btn bo-btn-ghost" href="skills-liste.php">Annuler</a>
  </div>
</form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
