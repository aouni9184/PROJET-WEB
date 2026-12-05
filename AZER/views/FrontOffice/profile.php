<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$uc = new UserController();
$me = $uc->getUserById(authId());
$errors = []; $msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $me['name'] = trim($_POST['name'] ?? '');
    $me['email'] = trim($_POST['email'] ?? '');
    $rules = ['name' => 'required|min:2|max:100', 'email' => 'required|email|max:150'];
    $pw = (string)($_POST['password'] ?? '');
    if ($pw !== '') {
        $rules['password'] = 'min:8|max:72';
        $rules['confirm'] = 'required|match:password';
    }
    $errors = validateFields($_POST, $rules);
    if (!isset($errors['email']) && $uc->emailExists($me['email'], authId())) $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
    if (!$errors) {
        try {
            $uc->updateProfile(authId(), $me['name'], $me['email'], $pw ?: null);
            loginUser($uc->getUserById(authId()));
            setFlash('Profil mis à jour.');
            go('profile.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$xp = class_exists('LearningProgressController') ? (new LearningProgressController())->getXp(authId()) : 0;
$title = 'Mon profil';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><div><p class="eyebrow">{ Profil }</p><h1>Mon profil</h1></div><?= badge($me['role'], 'info') ?></div>
<?php alert($msg); ?>
<div class="grid g2">
  <form class="card" method="post" data-validate-form novalidate>
    <?php token(); ?>
    <?php field('name', 'Nom', $me, 'required|min:2|max:100', $errors); ?>
    <?php field('email', 'E-mail', $me, 'required|email|max:150', $errors); ?>
    <?php field('password', 'Nouveau mot de passe (optionnel)', [], 'optional|min:8|max:72', $errors, 'password'); ?>
    <?php field('confirm', 'Confirmer le mot de passe', [], 'optional|match:password', $errors, 'password'); ?>
    <button class="btn btn-grad" type="submit">Enregistrer</button>
  </form>
  <div class="card">
    <p class="muted">Rôle</p><p><?= e(label($me['role'])) ?></p>
    <p class="muted mt">Statut</p><p><?= badge($me['status']) ?></p>
    <p class="muted mt">Membre depuis</p><p><?= e(fmtDate($me['created_at'])) ?></p>
    <p class="muted mt">Points XP</p><div class="stat-v" style="--c:var(--c-learn)"><?= (int)$xp ?></div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
