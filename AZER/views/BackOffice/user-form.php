<?php
require_once __DIR__ . '/../helpers.php';
$uc = new UserController();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? $uc->getUserById($id) : ['name' => '', 'email' => '', 'role' => 'client', 'status' => 'active'];
if ($id && !$d) { http_response_code(404); exit('Utilisateur introuvable'); }
$errors = []; $msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $d = ['name' => trim($_POST['name'] ?? ''), 'email' => trim($_POST['email'] ?? ''), 'role' => trim($_POST['role'] ?? ''), 'status' => trim($_POST['status'] ?? '')];
    $rules = [
        'name'   => 'required|min:2|max:100',
        'email'  => 'required|email|max:150',
        'role'   => 'required|in:' . implode(',', User::ROLES),
        'status' => 'required|in:' . implode(',', User::STATUSES),
    ];
    $pw = (string)($_POST['password'] ?? '');
    if (!$id || $pw !== '') $rules['password'] = 'required|min:8|max:72';
    $errors = validateFields($_POST, $rules);
    if (!isset($errors['email']) && $uc->emailExists($d['email'], $id)) $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
    if (!$errors) {
        try {
            $hash = $pw !== '' ? password_hash($pw, PASSWORD_DEFAULT) : '';
            $obj = new User($d['name'], $d['email'], $hash, $d['role'], $d['status']);
            if ($id) $uc->updateUser($obj, $id); else $uc->addUser($obj);
            setFlash('Enregistrement réussi.');
            go('users-liste.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = $id ? 'Modifier utilisateur' : 'Ajouter utilisateur';
require __DIR__ . '/includes/header.php';
$roleOpts = array_combine(User::ROLES, array_map('label', User::ROLES));
$statusOpts = array_combine(User::STATUSES, array_map('label', User::STATUSES));
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Utilisateurs &amp; Freelance</p>
    <h1><?= $id ? 'Modifier' : 'Ajouter' ?> — Utilisateur</h1>
  </div>
  <a class="bo-btn bo-btn-ghost" href="users-liste.php"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>
<?php alert($msg); ?>
<div class="bo-card bo-form-card">
  <div class="bo-card-head"><h2>Informations</h2></div>
  <div class="bo-card-body">
<form method="post" data-validate-form novalidate>
  <?php token(); ?>
  <?php field('name', 'Nom', $d, 'required|min:2|max:100', $errors); ?>
  <?php field('email', 'E-mail', $d, 'required|email|max:150', $errors); ?>
  <?php selectField('role', 'Rôle', $roleOpts, $d['role'] ?? '', 'required|in:' . implode(',', User::ROLES), $errors, false); ?>
  <?php selectField('status', 'Statut', $statusOpts, $d['status'] ?? '', 'required|in:' . implode(',', User::STATUSES), $errors, false); ?>
  <?php field('password', $id ? 'Nouveau mot de passe (optionnel)' : 'Mot de passe (8 caractères min)', [], ($id ? 'optional|' : 'required|') . 'min:8|max:72', $errors, 'password'); ?>
  <div class="actions">
    <button class="bo-btn bo-btn-primary" type="submit"><i class="fas fa-save"></i> Enregistrer</button>
    <a class="bo-btn bo-btn-ghost" href="users-liste.php">Annuler</a>
  </div>
</form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
