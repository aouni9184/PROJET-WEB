<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$mc = new MessageController();
$uc = new UserController();
$sendErr = []; $sendOld = ['receiver_id' => '', 'content' => ''];
$replyErr = []; $replyOld = ['content' => '']; $replyId = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $act = $_POST['action'] ?? '';
    if ($act === 'send') {
        $to = (int)($_POST['receiver_id'] ?? 0);
        $isReply = isset($_POST['reply_to']);
        $vals = ['receiver_id' => (string)$to, 'content' => trim($_POST['content'] ?? '')];
        $errs = validateFields($_POST, ['receiver_id' => 'required|int|minval:1', 'content' => 'required|min:2|max:2000']);
        if (!$errs && ($to === authId() || !$uc->getUserById($to))) $errs['receiver_id'] = 'Destinataire invalide.';
        if (!$errs) {
            $pid = (int)($_POST['project_id'] ?? 0);
            $mc->addMessage(new Message(authId(), $to, $vals['content'], $pid > 0 ? $pid : null));
            setFlash('Message envoyé.'); go('messages.php');
        }
        if ($isReply) { $replyId = (int)$_POST['reply_to']; $replyErr = $errs; $replyOld = $vals; }
        else { $sendErr = $errs; $sendOld = $vals; }
    } elseif ($act === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $m = $mc->getMessageById($id);
        if ($m && ((int)$m['sender_id'] === authId() || (int)$m['receiver_id'] === authId() || isRole('admin'))) {
            $mc->deleteMessage($id); setFlash('Message supprimé.');
        }
        go('messages.php');
    }
}

$inbox = $mc->getInbox(authId());
$sent = $mc->getSent(authId());
$mc->markAllRead(authId());
$userOpts = [];
foreach ($uc->getAllUsers() as $u) {
    if ((int)$u['id'] !== authId()) $userOpts[$u['id']] = $u['name'] . ' (' . label($u['role']) . ')';
}
$title = 'Messages';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><div><p class="eyebrow">{ Messagerie }</p><h1>Messages</h1></div></div>

<details class="card" <?= $sendErr ? 'open' : '' ?>>
  <summary class="btn btn-grad">+ Nouveau message</summary>
  <form method="post" data-validate-form novalidate class="mt">
    <?php token(); ?><input type="hidden" name="action" value="send">
    <?php selectField('receiver_id', 'Destinataire', $userOpts, $sendOld['receiver_id'], 'required|int|minval:1', $sendErr); ?>
    <?php textareaField('content', 'Message', $sendOld, 'required|min:2|max:2000', $sendErr, 3); ?>
    <button class="btn btn-grad" type="submit">Envoyer</button>
  </form>
</details>

<h2>Reçus (<?= count($inbox) ?>)</h2>
<?php if (!$inbox): ?><p class="muted">Votre boîte de réception est vide.</p><?php endif; ?>
<?php foreach ($inbox as $m): $isRep = ($replyId === (int)$m['id'] && $replyErr); ?>
  <article class="card">
    <div class="meta"><strong><?= e($m['other_name']) ?></strong><span><?= $m['type'] === 'proposal' ? badge('pending', 'info') . ' Proposition · ' : '' ?><?= e(fmtDate($m['created_at'])) ?></span></div>
    <?php if ($m['project_title']): ?><p class="muted">Projet : <a href="project-detail.php?id=<?= (int)$m['project_id'] ?>"><?= e($m['project_title']) ?></a></p><?php endif; ?>
    <p class="prose"><?= nl2br(e($m['content'])) ?></p>
    <div class="actions">
      <details <?= $isRep ? 'open' : '' ?>><summary class="btn">Répondre</summary>
        <form method="post" data-validate-form novalidate class="mt">
          <?php token(); ?><input type="hidden" name="action" value="send"><input type="hidden" name="reply_to" value="<?= (int)$m['id'] ?>">
          <input type="hidden" name="receiver_id" value="<?= (int)$m['sender_id'] ?>"><input type="hidden" name="project_id" value="<?= (int)$m['project_id'] ?>">
          <?php textareaField('content', 'Votre réponse', $isRep ? $replyOld : [], 'required|min:2|max:2000', $isRep ? $replyErr : [], 3); ?>
          <button class="btn btn-grad" type="submit">Envoyer</button>
        </form>
      </details>
      <?= postBtn('messages.php', ['action' => 'delete', 'id' => $m['id']], 'Supprimer', 'btn danger', 'Supprimer ce message ?') ?>
    </div>
  </article>
<?php endforeach; ?>

<h2 class="mt">Envoyés (<?= count($sent) ?>)</h2>
<?php foreach ($sent as $m): ?>
  <article class="card">
    <div class="meta"><span>→ <strong><?= e($m['other_name']) ?></strong></span><span><?= e(fmtDate($m['created_at'])) ?></span></div>
    <p class="prose"><?= nl2br(e($m['content'])) ?></p>
    <div class="actions"><?= postBtn('messages.php', ['action' => 'delete', 'id' => $m['id']], 'Supprimer', 'btn danger', 'Supprimer ce message ?') ?></div>
  </article>
<?php endforeach; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
