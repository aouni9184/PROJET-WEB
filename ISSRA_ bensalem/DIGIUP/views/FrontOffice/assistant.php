<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$csc = new ChatSessionController();
$cmc = new ChatMessageController();
$renErr = []; $renOld = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ajax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
    if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) {
        if ($ajax) { http_response_code(400); echo json_encode(['error' => 'Session expirée.']); exit; }
        setFlash('Session expirée.', 'error'); go('assistant.php');
    }
    $act = $_POST['action'] ?? 'send';
    if ($act === 'create_session') {
        $sid = $csc->addSession(new ChatSession(authId()));
        go('assistant.php?id=' . $sid);
    } elseif ($act === 'rename_session') {
        $sid = (int)($_POST['id'] ?? 0);
        if ($csc->getSessionById($sid, authId())) {
            $renOld = ['title' => trim($_POST['title'] ?? '')];
            $renErr = validateFields($_POST, ['title' => 'required|min:2|max:120']);
            if (!$renErr) {
                $csc->renameSession($sid, $renOld['title']);
                setFlash('Conversation renommée.'); go('assistant.php?id=' . $sid);
            }
        }
    } elseif ($act === 'delete_session') {
        $csc->deleteSession((int)($_POST['id'] ?? 0), authId());
        setFlash('Conversation supprimée.'); go('assistant.php');
    } elseif ($act === 'send') {
        $text = trim($_POST['content'] ?? '');
        $sid = (int)($_POST['session_id'] ?? 0);
        $session = $sid ? $csc->getSessionById($sid, authId()) : null;
        if ($text === '' || mb_strlen($text) > 1000) {
            if ($ajax) { http_response_code(422); echo json_encode(['error' => 'Message vide ou trop long (1000 caractères max).']); exit; }
            setFlash('Message vide ou trop long.', 'error'); go('assistant.php');
        }
        if (!$session) {
            $sid = $csc->addSession(new ChatSession(authId(), mb_substr($text, 0, 60)));
        } elseif ($cmc->countBySession($sid) === 0) {
            $csc->renameSession($sid, mb_substr($text, 0, 60));
        }
        $history = $cmc->getBySession($sid);
        $cmc->addChatMessage(new ChatMessage($sid, 'user', $text));
        $reply = AIFactory::make()->reply($text, $history);
        $cmc->addChatMessage(new ChatMessage($sid, 'bot', $reply));
        if ($ajax) { header('Content-Type: application/json'); echo json_encode(['reply' => $reply, 'session' => $sid]); exit; }
        go('assistant.php?id=' . $sid);
    }
}

$sessions = $csc->getForUser(authId());
$curId = (int)($_GET['id'] ?? 0);
$current = $curId ? $csc->getSessionById($curId, authId()) : ($sessions[0] ?? null);
$messages = $current ? $cmc->getBySession((int)$current['id']) : [];
$demo = AIFactory::make()->isDemo();
$title = 'AI Career Assistant';
require __DIR__ . '/includes/header.php';
?>
<div class="chat-layout">
  <aside class="card chat-list">
    <form method="post"><?php token(); ?><input type="hidden" name="action" value="create_session"><button class="btn btn-grad full" type="submit">+ Nouvelle conversation</button></form>
    <p class="eyebrow mt">{ Historique }</p>
    <?php if (!$sessions): ?><p class="muted">Aucune conversation.</p><?php endif; ?>
    <?php foreach ($sessions as $s): ?>
      <div class="chat-item <?= $current && (int)$current['id'] === (int)$s['id'] ? 'active' : '' ?>">
        <a href="assistant.php?id=<?= (int)$s['id'] ?>"><?= e(excerpt($s['title'], 28)) ?><small class="muted"><?= e(fmtDate($s['created_at'])) ?></small></a>
        <?= postBtn('assistant.php', ['action' => 'delete_session', 'id' => $s['id']], '×', 'btn danger', 'Supprimer cette conversation ?') ?>
      </div>
    <?php endforeach; ?>
  </aside>

  <section class="card chat-main">
    <header class="chat-head">
      <div><p class="eyebrow">{ AI Career Assistant }</p><h2><?= $current ? e($current['title']) : 'Nouvelle conversation' ?></h2></div>
      <div class="actions">
        <?php if ($current): ?>
          <details <?= $renErr ? 'open' : '' ?>>
            <summary class="btn">Renommer</summary>
            <form method="post" data-validate-form novalidate class="mt">
              <?php token(); ?><input type="hidden" name="action" value="rename_session"><input type="hidden" name="id" value="<?= (int)$current['id'] ?>">
              <?php field('title', 'Titre', $renErr ? $renOld : $current, 'required|min:2|max:120', $renErr); ?>
              <button class="btn btn-grad" type="submit">Enregistrer</button>
            </form>
          </details>
        <?php endif; ?>
        <?php if ($demo): ?><span class="badge b-info">Mode démo</span><?php endif; ?>
      </div>
    </header>
    <div class="chat-log" id="chat-log">
      <?php if (!$messages): ?>
        <div class="bubble bot">Bonjour ! Posez-moi vos questions sur les métiers du numérique, les compétences à développer, le freelancing ou votre CV.</div>
        <div class="suggestions">
          <?php foreach (['Quels métiers du numérique ?', 'Quelles compétences apprendre ?', 'Conseils pour mon CV', 'Comment démarrer en freelance ?'] as $sg): ?>
            <button type="button" class="btn" data-suggest="<?= e($sg) ?>"><?= e($sg) ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <?php foreach ($messages as $m): ?>
        <div class="bubble <?= $m['sender'] === 'user' ? 'user' : 'bot' ?>"><?= nl2br(e($m['content'])) ?></div>
      <?php endforeach; ?>
    </div>
    <div class="chat-form-wrap">
      <form class="chat-form" id="chat-form" method="post" action="assistant.php" novalidate>
        <?php token(); ?><input type="hidden" name="action" value="send">
        <input type="hidden" name="session_id" value="<?= $current ? (int)$current['id'] : 0 ?>">
        <div class="field" style="flex:1;margin:0">
          <input type="text" name="content" placeholder="Écrivez votre question…" autocomplete="off" data-rules="required|min:1|max:1000">
        </div>
        <button class="btn btn-grad" type="submit">Envoyer</button>
      </form>
    </div>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
