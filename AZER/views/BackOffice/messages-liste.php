<?php
require_once __DIR__ . '/../helpers.php';
$mc = new MessageController();
$rows = $mc->getAllMessages();
$title = 'Messages';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Creator &amp; Messages</p>
    <h1>Messages &amp; Propositions</h1>
  </div>
</div>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Messages &amp; Propositions</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>De</th><th>À</th><th>Type</th><th>Projet</th><th>Message</th><th>Date</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['sender_name']) ?></td>
      <td><?= e($r['receiver_name']) ?></td>
      <td><?= badge($r['type'] === 'proposal' ? 'pending' : 'open', $r['type'] === 'proposal' ? 'info' : 'open') ?> <?= e($r['type']) ?></td>
      <td><?= e($r['project_title'] ?? '-') ?></td>
      <td><?= e(excerpt($r['content'], 60)) ?></td>
      <td><?= e(fmtDate($r['created_at'])) ?></td>
      <td><?= postBtn('delete-message.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer ce message ?') ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
