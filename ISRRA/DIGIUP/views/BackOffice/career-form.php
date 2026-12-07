<?php
require_once __DIR__ . '/../helpers.php';
$cc = new CareerController();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? $cc->getCareerById($id) : ['title' => '', 'demand_level' => 'medium', 'description' => ''];
if ($id && !$d) { http_response_code(404); exit('Métier introuvable'); }
$errors = []; $msg = '';
$demandOpts = array_combine(Career::DEMAND_LEVELS, array_map('label', Career::DEMAND_LEVELS));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $d = ['title' => trim($_POST['title'] ?? ''), 'demand_level' => trim($_POST['demand_level'] ?? ''), 'description' => trim($_POST['description'] ?? '')];
    $errors = validateFields($_POST, [
        'title' => 'required|min:3|max:120',
        'demand_level' => 'required|in:' . implode(',', Career::DEMAND_LEVELS),
        'description' => 'required|min:15|max:2000',
    ]);
    if (!$errors) {
        try {
            $obj = new Career($d['title'], $d['description'], $d['demand_level']);
            if ($id) $cc->updateCareer($obj, $id); else $cc->addCareer($obj);
            setFlash('Enregistrement réussi.');
            go('careers-liste.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = $id ? 'Modifier métier' : 'Ajouter métier';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Carrières &amp; Learn</p>
    <h1><?= $id ? 'Modifier' : 'Ajouter' ?> — Métier</h1>
  </div>
  <a class="bo-btn bo-btn-ghost" href="careers-liste.php"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>
<?php alert($msg); ?>
<div class="bo-card bo-form-card">
  <div class="bo-card-head"><h2>Informations</h2></div>
  <div class="bo-card-body">
<form method="post" data-validate-form novalidate>
  <?php token(); ?>
  <?php field('title', 'Titre', $d, 'required|min:3|max:120', $errors); ?>
  <?php selectField('demand_level', 'Niveau de demande', $demandOpts, $d['demand_level'], 'required|in:' . implode(',', Career::DEMAND_LEVELS), $errors, false); ?>
  <?php textareaField('description', 'Description (15 caractères min)', $d, 'required|min:15|max:2000', $errors); ?>
  <div class="actions">
    <button class="bo-btn bo-btn-primary" type="submit"><i class="fas fa-save"></i> Enregistrer</button>
    <a class="bo-btn bo-btn-ghost" href="careers-liste.php">Annuler</a>
  </div>
</form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
