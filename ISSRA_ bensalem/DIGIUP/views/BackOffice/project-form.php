<?php
require_once __DIR__ . '/../helpers.php';
$pc = new ProjectController();
$uc = new UserController();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? $pc->getProjectById($id) : ['title' => '', 'budget_min' => '', 'budget_max' => '', 'status' => 'open', 'description' => '', 'client_id' => authId()];
if ($id && !$d) { http_response_code(404); exit('Projet introuvable'); }
$errors = []; $msg = '';

$userOpts = [];
foreach ($uc->getAllUsers() as $u) $userOpts[$u['id']] = $u['name'] . ' (' . label($u['role']) . ')';
$statusOpts = array_combine(Project::STATUSES, array_map('label', Project::STATUSES));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $d = [
        'title' => trim($_POST['title'] ?? ''),
        'budget_min' => trim($_POST['budget_min'] ?? ''),
        'budget_max' => trim($_POST['budget_max'] ?? ''),
        'status' => trim($_POST['status'] ?? 'open'),
        'description' => trim($_POST['description'] ?? ''),
        'client_id' => (int)($_POST['client_id'] ?? ($d['client_id'] ?? authId())),
    ];
    $errors = validateFields($_POST, [
        'title' => 'required|min:5|max:150',
        'budget_min' => 'required|numeric|minval:0',
        'budget_max' => 'required|numeric|minval:0|gte_field:budget_min',
        'status' => 'required|in:' . implode(',', Project::STATUSES),
        'description' => 'required|min:20|max:3000',
        'client_id' => 'required|int|minval:1',
    ]);
    if (!$errors) {
        try {
            $obj = new Project($d['title'], $d['description'], (float)$d['budget_min'], (float)$d['budget_max'], (int)$d['client_id'], $d['status']);
            if ($id) $pc->updateProject($obj, $id); else $pc->addProject($obj);
            setFlash('Enregistrement réussi.');
            go('projects-liste.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = $id ? 'Modifier projet' : 'Ajouter projet';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Utilisateurs &amp; Freelance</p>
    <h1><?= $id ? 'Modifier' : 'Ajouter' ?> — Projet</h1>
  </div>
  <a class="bo-btn bo-btn-ghost" href="projects-liste.php"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>
<?php alert($msg); ?>
<div class="bo-card bo-form-card">
  <div class="bo-card-head"><h2>Informations</h2></div>
  <div class="bo-card-body">
<form method="post" data-validate-form novalidate>
  <?php token(); ?>
  <?php field('title', 'Titre', $d, 'required|min:5|max:150', $errors); ?>
  <div class="row2">
    <?php field('budget_min', 'Budget minimum (TND)', $d, 'required|numeric|minval:0', $errors); ?>
    <?php field('budget_max', 'Budget maximum (TND)', $d, 'required|numeric|minval:0|gte_field:budget_min', $errors); ?>
  </div>
  <?php selectField('status', 'Statut', $statusOpts, $d['status'], 'required|in:' . implode(',', Project::STATUSES), $errors, false); ?>
  <?php if (!$id) selectField('client_id', 'Client', $userOpts, $d['client_id'], 'required|int|minval:1', $errors, false); else { ?><input type="hidden" name="client_id" value="<?= (int)$d['client_id'] ?>"><?php } ?>
  <?php textareaField('description', 'Description (20 caractères min)', $d, 'required|min:20|max:3000', $errors); ?>
  <div class="actions">
    <button class="bo-btn bo-btn-primary" type="submit"><i class="fas fa-save"></i> Enregistrer</button>
    <a class="bo-btn bo-btn-ghost" href="projects-liste.php">Annuler</a>
  </div>
</form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
