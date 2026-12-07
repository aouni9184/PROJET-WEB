<?php
require_once __DIR__ . '/../helpers.php';
$csc = new ChatSessionController();
$uc = new UserController();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? $csc->getSessionByIdAdmin($id) : ['title' => '', 'user_id' => authId()];
if ($id && !$d) { http_response_code(404); exit('Session introuvable'); }
$errors = []; $msg = '';

$userOpts = [];
foreach ($uc->getAllUsers() as $u) $userOpts[$u['id']] = $u['name'] . ' (' . label($u['role']) . ')';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $d = [
        'title' => trim($_POST['title'] ?? ''),
        'user_id' => (int)($_POST['user_id'] ?? ($d['user_id'] ?? authId())),
    ];
    $errors = validateFields($_POST, [
        'title' => 'required|min:2|max:120',
        'user_id' => 'required|int|minval:1',
    ]);
    if (!$errors) {
        try {
            $obj = new ChatSession((int)$d['user_id'], $d['title']);
            if ($id) $csc->updateSession($obj, $id); else $csc->addSession($obj);
            setFlash('Enregistrement réussi.');
            go('chat-sessions-liste.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = $id ? 'Modifier session IA' : 'Ajouter session IA';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">AI Career Assistant</p>
    <h1><?= $id ? 'Modifier' : 'Ajouter' ?> — Session de chat</h1>
  </div>
  <a class="bo-btn bo-btn-ghost" href="chat-sessions-liste.php"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>
<?php alert($msg); ?>
<div class="bo-card bo-form-card">
  <div class="bo-card-head"><h2>Informations</h2></div>
  <div class="bo-card-body">
<form method="post" data-validate-form novalidate>
  <?php token(); ?>
  <?php field('title', 'Titre de la conversation', $d, 'required|min:2|max:120', $errors); ?>
  <?php selectField('user_id', 'Utilisateur', $userOpts, $d['user_id'], 'required|int|minval:1', $errors, false); ?>
  <div class="actions">
    <button class="bo-btn bo-btn-primary" type="submit"><i class="fas fa-save"></i> Enregistrer</button>
    <a class="bo-btn bo-btn-ghost" href="chat-sessions-liste.php">Annuler</a>
  </div>
</form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
