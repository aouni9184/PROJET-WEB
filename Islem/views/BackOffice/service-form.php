<?php
require_once __DIR__ . '/../helpers.php';
$sc = new ServiceController();
$uc = new UserController();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? $sc->getServiceById($id) : ['title' => '', 'category' => 'Développement web', 'price' => '', 'description' => '', 'freelancer_id' => authId()];
if ($id && !$d) { http_response_code(404); exit('Service introuvable'); }
$errors = []; $msg = '';

$userOpts = [];
foreach ($uc->getAllUsers() as $u) $userOpts[$u['id']] = $u['name'] . ' (' . label($u['role']) . ')';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $d = [
        'title' => trim($_POST['title'] ?? ''),
        'category' => trim($_POST['category'] ?? ''),
        'price' => trim($_POST['price'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'freelancer_id' => (int)($_POST['freelancer_id'] ?? ($d['freelancer_id'] ?? authId())),
    ];
    $errors = validateFields($_POST, [
        'title' => 'required|min:5|max:150',
        'category' => 'required|min:2|max:60',
        'price' => 'required|numeric|minval:0',
        'description' => 'required|min:20|max:3000',
        'freelancer_id' => 'required|int|minval:1',
    ]);
    if (!$errors) {
        try {
            $obj = new Service($d['title'], $d['description'], (float)$d['price'], $d['category'], (int)$d['freelancer_id']);
            if ($id) $sc->updateService($obj, $id); else $sc->addService($obj);
            setFlash('Enregistrement réussi.');
            go('services-liste.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = $id ? 'Modifier service' : 'Ajouter service';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Utilisateurs &amp; Freelance</p>
    <h1><?= $id ? 'Modifier' : 'Ajouter' ?> — Service</h1>
  </div>
  <a class="bo-btn bo-btn-ghost" href="services-liste.php"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>
<?php alert($msg); ?>
<div class="bo-card bo-form-card">
  <div class="bo-card-head"><h2>Informations</h2></div>
  <div class="bo-card-body">
<form method="post" data-validate-form novalidate>
  <?php token(); ?>
  <?php field('title', 'Titre', $d, 'required|min:5|max:150', $errors); ?>
  <?php field('category', 'Catégorie', $d, 'required|min:2|max:60', $errors); ?>
  <?php field('price', 'Prix (TND)', $d, 'required|numeric|minval:0', $errors); ?>
  <?php if (!$id) selectField('freelancer_id', 'Freelancer', $userOpts, $d['freelancer_id'], 'required|int|minval:1', $errors, false); else { ?><input type="hidden" name="freelancer_id" value="<?= (int)$d['freelancer_id'] ?>"><?php } ?>
  <?php textareaField('description', 'Description (20 caractères min)', $d, 'required|min:20|max:3000', $errors); ?>
  <div class="actions">
    <button class="bo-btn bo-btn-primary" type="submit"><i class="fas fa-save"></i> Enregistrer</button>
    <a class="bo-btn bo-btn-ghost" href="services-liste.php">Annuler</a>
  </div>
</form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
