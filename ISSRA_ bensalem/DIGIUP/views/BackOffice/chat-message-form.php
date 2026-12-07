<?php
require_once __DIR__ . '/../helpers.php';
$cmc = new ChatMessageController();
$csc = new ChatSessionController();
$id = (int)($_GET['id'] ?? 0);
$d = $id ? $cmc->getChatMessageById($id) : ['session_id' => '', 'sender' => 'user', 'content' => ''];
if ($id && !$d) { http_response_code(404); exit('Message IA introuvable'); }
$errors = []; $msg = '';

$sessionOpts = [];
foreach ($csc->getAllSessions() as $s) $sessionOpts[$s['id']] = $s['title'] . ' (' . $s['user_name'] . ')';
$senderOpts = ['user' => 'Utilisateur (user)', 'bot' => 'Assistant (bot)'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $d = [
        'session_id' => (int)($_POST['session_id'] ?? 0),
        'sender' => trim($_POST['sender'] ?? 'user'),
        'content' => trim($_POST['content'] ?? ''),
    ];
    $errors = validateFields($_POST, [
        'session_id' => 'required|int|minval:1',
        'sender' => 'required|in:' . implode(',', ChatMessage::SENDERS),
        'content' => 'required|min:1|max:2000',
    ]);
    if (!$errors) {
        try {
            $obj = new ChatMessage((int)$d['session_id'], $d['sender'], $d['content']);
            if ($id) $cmc->updateChatMessageFull($obj, $id); else $cmc->addChatMessage($obj);
            setFlash('Enregistrement réussi.');
            go('chat-messages-liste.php');
        } catch (Throwable $e) {
            $msg = errorText($e);
        }
    }
}
$title = $id ? 'Modifier message IA' : 'Ajouter message IA';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">AI Career Assistant</p>
    <h1><?= $id ? 'Modifier' : 'Ajouter' ?> — Message IA</h1>
  </div>
  <a class="bo-btn bo-btn-ghost" href="chat-messages-liste.php"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>
<?php alert($msg); ?>
<div class="bo-card bo-form-card">
  <div class="bo-card-head"><h2>Informations</h2></div>
  <div class="bo-card-body">
<form method="post" data-validate-form novalidate>
  <?php token(); ?>
  <?php selectField('session_id', 'Session de chat', $sessionOpts, $d['session_id'], 'required|int|minval:1', $errors); ?>
  <?php selectField('sender', 'Émetteur', $senderOpts, $d['sender'], 'required|in:' . implode(',', ChatMessage::SENDERS), $errors, false); ?>
  <?php textareaField('content', 'Contenu', $d, 'required|min:1|max:2000', $errors); ?>
  <div class="actions">
    <button class="bo-btn bo-btn-primary" type="submit"><i class="fas fa-save"></i> Enregistrer</button>
    <a class="bo-btn bo-btn-ghost" href="chat-messages-liste.php">Annuler</a>
  </div>
</form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
