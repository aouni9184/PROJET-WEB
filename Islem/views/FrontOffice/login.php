<?php
require_once __DIR__ . '/../helpers.php';
if (authUser()) go('dashboard.php');
$errors = []; $old = []; $global = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $old = ['email' => trim($_POST['email'] ?? '')];
    $errors = validateFields($_POST, ['email' => 'required|email', 'password' => 'required']);
    if (!$errors) {
        $u = (new UserController())->findByEmail($old['email']);
        if (!$u || !password_verify((string)($_POST['password'] ?? ''), $u['password_hash'])) {
            $global = 'E-mail ou mot de passe incorrect.';
        } elseif ($u['status'] !== 'active') {
            $global = 'Ce compte n’est pas actif. Contactez l’administrateur.';
        } else {
            loginUser($u);
            setFlash('Bienvenue, ' . $u['name'] . ' !');
            go($u['role'] === 'admin' ? '../BackOffice/dashboard.php' : 'dashboard.php');
        }
    }
}
$title = 'Connexion';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap">
  <form class="card auth-card" method="post" data-validate-form novalidate>
    <p class="eyebrow">{ Espace Membre }</p>
    <h1>Connexion à DIGIUP</h1>
    <p class="muted" style="margin:-8px 0 18px">Accédez à votre tableau de bord et vos missions.</p>
    <?php alert($global); ?>
    <?php token(); ?>
    <?php field('email', 'E-mail', $old, 'required|email', $errors); ?>
    <?php field('password', 'Mot de passe', [], 'required', $errors, 'password'); ?>
    <button class="btn btn-grad full" type="submit">Login</button>
    <p class="muted mt">Pas encore de compte ? <a href="register.php">Sign Up</a></p>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
