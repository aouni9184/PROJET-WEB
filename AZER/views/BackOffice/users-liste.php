<?php
require_once __DIR__ . '/../helpers.php';
$uc = new UserController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $uid = (int)($_POST['id'] ?? 0);
    if ($uid === authId()) {
        setFlash('Vous ne pouvez pas modifier votre propre rôle/statut ici.', 'error');
    } elseif (isset($_POST['role']) && in_array($_POST['role'], User::ROLES, true)) {
        $uc->setRole($uid, $_POST['role']);
        setFlash('Rôle mis à jour.');
    } elseif (isset($_POST['status']) && in_array($_POST['status'], User::STATUSES, true)) {
        $uc->setStatus($uid, $_POST['status']);
        setFlash('Statut mis à jour.');
    }
    go('users-liste.php');
}
$q = trim((string)($_GET['q'] ?? ''));
$rows = $uc->getAllUsers();
if ($q !== '') $rows = array_values(array_filter($rows, fn($r) => stripos($r['name'] . ' ' . $r['email'] . ' ' . $r['role'], $q) !== false));
$title = 'Utilisateurs';
require __DIR__ . '/includes/header.php';
?>
<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Utilisateurs &amp; Freelance</p>
    <h1>Utilisateurs</h1>
  </div>
  <a class="bo-btn bo-btn-primary" href="user-form.php"><i class="fas fa-plus"></i> Ajouter un utilisateur</a>
</div>
<form method="get" class="bo-filter-bar">
  <?php field('q', 'Rechercher', ['q' => $q]); ?>
  <button class="bo-btn bo-btn-ghost" type="submit"><i class="fas fa-search"></i> Rechercher</button>
</form>
<div class="bo-card">
  <div class="bo-card-head">
    <h2>Liste — Utilisateurs</h2>
    <span class="bo-count-pill"><?= count($rows) ?></span>
  </div>
  <div class="bo-card-body">
<div class="table-responsive">
<table class="bo-table">
  <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th>Inscrit le</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): $self = (int)$r['id'] === authId(); ?>
    <tr>
      <td><?= e($r['name']) ?></td>
      <td><?= e($r['email']) ?></td>
      <td>
        <?php if ($self): ?><?= e(label($r['role'])) ?>
        <?php else: ?>
          <form class="inline" method="post"><?php token(); ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <select name="role" data-autosubmit><?php foreach (User::ROLES as $rl): ?><option value="<?= e($rl) ?>" <?= $r['role'] === $rl ? 'selected' : '' ?>><?= e(label($rl)) ?></option><?php endforeach; ?></select>
          </form>
        <?php endif; ?>
      </td>
      <td>
        <?php if ($self): ?><?= badge($r['status']) ?>
        <?php else: ?>
          <form class="inline" method="post"><?php token(); ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <select name="status" data-autosubmit><?php foreach (User::STATUSES as $st): ?><option value="<?= e($st) ?>" <?= $r['status'] === $st ? 'selected' : '' ?>><?= e(label($st)) ?></option><?php endforeach; ?></select>
          </form>
        <?php endif; ?>
      </td>
      <td><?= e(fmtDate($r['created_at'])) ?></td>
      <td class="actions">
        <?php if ($self): ?>
          <a class="bo-btn bo-btn-sm bo-btn-ghost" href="../FrontOffice/profile.php">Mon profil</a>
        <?php else: ?>
          <a class="bo-btn bo-btn-sm bo-btn-ghost" href="user-form.php?id=<?= (int)$r['id'] ?>">Modifier</a>
          <?= postBtn('delete-user.php', ['id' => $r['id']], 'Supprimer', 'bo-btn bo-btn-sm bo-btn-danger', 'Supprimer cet utilisateur ?') ?>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
