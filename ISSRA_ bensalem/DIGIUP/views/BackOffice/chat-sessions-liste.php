<?php
require_once __DIR__ . '/../helpers.php';
$csc = new ChatSessionController();
$q = trim((string)($_GET['q'] ?? ''));
$rows = $csc->getAllSessions();
if ($q !== '') $rows = array_values(array_filter($rows, fn($r) => stripos($r['title'] . ' ' . $r['user_name'], $q) !== false));
$title = 'Sessions IA';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">AI Career Assistant</p>
    <h1>Sessions de chat</h1>
  </div>
  <a class="bo-btn bo-btn-primary" href="chat-session-form.php"><i class="fas fa-plus"></i> Ajouter une session</a>
</div>
<form method="get" class="bo-filter-bar">
  <?php field('q', 'Rechercher', ['q' => $q]); ?>
  <button class="bo-btn bo-btn-ghost" type="submit"><i class="fas fa-search"></i> Rechercher</button>
</form>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Sessions de chat</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>Titre</th><th>Utilisateur</th><th>Messages</th><th>Créée le</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['title']) ?></td>
      <td><?= e($r['user_name']) ?></td>
      <td><?= (int)$r['msg_count'] ?></td>
      <td><?= e(fmtDate($r['created_at'])) ?></td>
      <td class="actions">
        <a class="bo-btn bo-btn-sm bo-btn-ghost" href="chat-session-form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
        <?= postBtn('delete-chat-session.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer cette session et ses messages ?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
