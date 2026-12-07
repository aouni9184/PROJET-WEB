<?php
require_once __DIR__ . '/../helpers.php';
$cmc = new ChatMessageController();
$q = trim((string)($_GET['q'] ?? ''));
$rows = $cmc->getAllChatMessages();
if ($q !== '') $rows = array_values(array_filter($rows, fn($r) => stripos($r['content'] . ' ' . $r['session_title'] . ' ' . $r['user_name'], $q) !== false));
$title = 'Messages IA';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">AI Career Assistant</p>
    <h1>Messages IA</h1>
  </div>
  <a class="bo-btn bo-btn-primary" href="chat-message-form.php"><i class="fas fa-plus"></i> Ajouter un message IA</a>
</div>
<form method="get" class="bo-filter-bar">
  <?php field('q', 'Rechercher', ['q' => $q]); ?>
  <button class="bo-btn bo-btn-ghost" type="submit"><i class="fas fa-search"></i> Rechercher</button>
</form>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Messages IA</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>Session</th><th>Utilisateur</th><th>Émetteur</th><th>Contenu</th><th>Date</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['session_title']) ?></td>
      <td><?= e($r['user_name']) ?></td>
      <td><?= badge($r['sender'] === 'bot' ? 'info' : 'open', $r['sender'] === 'bot' ? 'info' : 'open') ?> <?= e($r['sender']) ?></td>
      <td><?= e(excerpt($r['content'], 65)) ?></td>
      <td><?= e(fmtDate($r['created_at'])) ?></td>
      <td class="actions">
        <a class="bo-btn bo-btn-sm bo-btn-ghost" href="chat-message-form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
        <?= postBtn('delete-chat-message.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer ce message ?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
