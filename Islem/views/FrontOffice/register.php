<?php
require_once __DIR__ . '/../helpers.php';
if (authUser()) go('dashboard.php');
$errors = []; $old = []; $msg = '';
$roleOpts = [
    'freelancer' => 'Freelancer – je propose mes services',
    'client'     => 'Client – je publie des projets ou des campagnes',
    'creator'    => 'Creator – je crée du contenu',
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $old = ['name' => trim($_POST['name'] ?? ''), 'email' => trim($_POST['email'] ?? ''), 'role' => trim($_POST['role'] ?? '')];
    $errors = validateFields($_POST, [
        'name' => 'required|min:2|max:100',
        'email' => 'required|email|max:150',
        'role' => 'required|in:freelancer,client,creator',
        'password' => 'required|min:8|max:72',
        'confirm' => 'required|match:password',
    ]);
    $uc = new UserController();
    if (!isset($errors['email']) && $uc->emailExists($old['email'])) $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
    if (!$errors) {
        try {
            $uc->addUser(new User($old['name'], $old['email'], password_hash((string)$_POST['password'], PASSWORD_DEFAULT), $old['role'], 'active'));
            loginUser($uc->findByEmail($old['email']));
            setFlash('Compte créé avec succès. Bienvenue sur DIGIUP !');
            go('dashboard.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = 'Inscription';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap">
  <form class="card auth-card" method="post" data-validate-form novalidate>
    <p class="eyebrow">{ Inscription }</p>
    <h1>Créer un compte</h1>
    <p class="muted" style="margin:-8px 0 18px">Choisissez votre profil et rejoignez la plateforme.</p>
    <?php alert($msg); ?>
    <?php token(); ?>
    <?php field('name', 'Nom', $old, 'required|min:2|max:100', $errors); ?>
    <?php field('email', 'E-mail', $old, 'required|email|max:150', $errors); ?>
    <?php selectField('role', 'Je suis', $roleOpts, $old['role'] ?? '', 'required|in:freelancer,client,creator', $errors); ?>
    <?php field('password', 'Mot de passe (8 caractères min)', [], 'required|min:8|max:72', $errors, 'password'); ?>
    <?php field('confirm', 'Confirmer le mot de passe', [], 'required|match:password', $errors, 'password'); ?>
    <button class="btn btn-grad full" type="submit">Sign Up</button>
    <p class="muted mt">Déjà inscrit ? <a href="login.php">Login</a></p>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
