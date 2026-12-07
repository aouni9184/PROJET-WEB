<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$pc = new ProjectController();
$mc = class_exists('MessageController') ? new MessageController() : null;
$id = (int)($_GET['id'] ?? 0);
$p = $pc->getProjectById($id);
if (!$p) { http_response_code(404); exit('Projet introuvable'); }

$isOwner = isRole('admin') || (int)$p['client_id'] === authId();
$canPropose = $mc && isRole('freelancer') && $p['status'] === 'open';
$alreadyProposed = $mc && isRole('freelancer') && $mc->hasProposal($id, authId());
$editErr = []; $editOld = $p; $propErr = []; $propOld = ['price' => '', 'content' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $act = $_POST['action'] ?? '';
    if ($act === 'update' && $isOwner) {
        $editOld = ['title' => trim($_POST['title'] ?? ''), 'budget_min' => trim($_POST['budget_min'] ?? ''), 'budget_max' => trim($_POST['budget_max'] ?? ''), 'status' => trim($_POST['status'] ?? ''), 'description' => trim($_POST['description'] ?? '')];
        $editErr = validateFields($_POST, [
            'title' => 'required|min:5|max:150', 'budget_min' => 'required|numeric|minval:0',
            'budget_max' => 'required|numeric|minval:0|gte_field:budget_min',
            'status' => 'required|in:' . implode(',', Project::STATUSES), 'description' => 'required|min:20|max:3000',
        ]);
        if (!$editErr) {
            $pc->updateProject(new Project($editOld['title'], $editOld['description'], (float)$editOld['budget_min'], (float)$editOld['budget_max'], (int)$p['client_id'], $editOld['status']), $id);
            setFlash('Projet mis à jour.');
            go('project-detail.php?id=' . $id);
        }
    } elseif ($act === 'setStatus' && $isOwner) {
        $st = $_POST['status'] ?? '';
        if (in_array($st, ['completed', 'cancelled'], true)) { $pc->setStatus($id, $st); setFlash('Statut du projet mis à jour.'); }
        go('project-detail.php?id=' . $id);
    } elseif ($act === 'delete' && $isOwner) {
        $pc->deleteProject($id);
        setFlash('Projet supprimé.');
        go('projects.php');
    } elseif ($act === 'propose' && $canPropose && !$alreadyProposed) {
        $propOld = ['price' => trim($_POST['price'] ?? ''), 'content' => trim($_POST['content'] ?? '')];
        $propErr = validateFields($_POST, ['price' => 'required|numeric|minval:1', 'content' => 'required|min:20|max:2000']);
        if (!$propErr) {
            $mc->addMessage(new Message(authId(), (int)$p['client_id'], 'Budget proposé : ' . (float)$propOld['price'] . " TND\n\n" . $propOld['content'], $id, 'proposal'));
            setFlash('Proposition envoyée au client.');
            go('project-detail.php?id=' . $id);
        }
    } elseif ($act === 'accept' && $mc && $p['status'] === 'open' && (int)$p['client_id'] === authId()) {
        $fid = (int)($_POST['freelancer_id'] ?? 0);
        if ($mc->hasProposal($id, $fid)) {
            $pc->assignFreelancer($id, $fid);
            $mc->addMessage(new Message(authId(), $fid, 'Votre proposition pour « ' . $p['title'] . ' » a été acceptée.', $id, 'message'));
            setFlash('Proposition validée : le projet est en cours.');
        }
        go('project-detail.php?id=' . $id);
    }
}

$proposals = ($isOwner && $mc) ? $mc->getProposals($id) : [];
$statusOpts = array_combine(Project::STATUSES, array_map('label', Project::STATUSES));
$title = $p['title'];
require __DIR__ . '/includes/header.php';
?>
<p><a href="projects.php">← Retour aux projets</a></p>
<article class="card">
  <?= badge($p['status']) ?>
  <h1><?= e($p['title']) ?></h1>
  <p class="meta"><span>Client : <strong><?= e($p['client_name']) ?></strong></span><span><?= e(fmtDate($p['created_at'])) ?></span>
    <?php if ($p['freelancer_name']): ?><span>Freelancer : <strong><?= e($p['freelancer_name']) ?></strong></span><?php endif; ?></p>
  <p class="price"><?= e(money($p['budget_min'])) ?> – <?= e(money($p['budget_max'])) ?></p>
  <p class="prose"><?= nl2br(e($p['description'])) ?></p>

  <?php if ($isOwner): ?>
    <div class="actions">
      <?php if ($p['status'] === 'in_progress'): ?>
        <?= postBtn('project-detail.php?id=' . $id, ['action' => 'setStatus', 'status' => 'completed'], 'Valider : terminé', 'btn btn-grad') ?>
      <?php endif; ?>
      <?php if (in_array($p['status'], ['open', 'in_progress'], true)): ?>
        <?= postBtn('project-detail.php?id=' . $id, ['action' => 'setStatus', 'status' => 'cancelled'], 'Annuler', 'btn danger', 'Annuler ce projet ?') ?>
      <?php endif; ?>
      <?= postBtn('project-detail.php?id=' . $id, ['action' => 'delete'], 'Supprimer', 'btn danger', 'Supprimer définitivement ce projet ?') ?>
    </div>
    <details class="mt" <?= $editErr ? 'open' : '' ?>>
      <summary class="btn">Modifier ce projet</summary>
      <form method="post" data-validate-form novalidate class="mt">
        <?php token(); ?><input type="hidden" name="action" value="update">
        <?php field('title', 'Titre', $editOld, 'required|min:5|max:150', $editErr); ?>
        <div class="row2">
          <?php field('budget_min', 'Budget min (TND)', $editOld, 'required|numeric|minval:0', $editErr); ?>
          <?php field('budget_max', 'Budget max (TND)', $editOld, 'required|numeric|minval:0|gte_field:budget_min', $editErr); ?>
        </div>
        <?php selectField('status', 'Statut', $statusOpts, $editOld['status'], 'required|in:' . implode(',', Project::STATUSES), $editErr, false); ?>
        <?php textareaField('description', 'Description', $editOld, 'required|min:20|max:3000', $editErr); ?>
        <button class="btn btn-grad" type="submit">Enregistrer</button>
      </form>
    </details>
  <?php endif; ?>
</article>

<?php if ($canPropose): ?>
<section class="card">
  <h2>Proposer mes services</h2>
  <?php if ($alreadyProposed): ?><p class="notice">Vous avez déjà envoyé une proposition pour ce projet.</p>
  <?php else: ?>
    <form method="post" data-validate-form novalidate>
      <?php token(); ?><input type="hidden" name="action" value="propose">
      <?php field('price', 'Votre prix (TND)', $propOld, 'required|numeric|minval:1', $propErr); ?>
      <?php textareaField('content', 'Votre proposition (20 caractères min)', $propOld, 'required|min:20|max:2000', $propErr); ?>
      <button class="btn btn-grad" type="submit">Envoyer la proposition</button>
    </form>
  <?php endif; ?>
</section>
<?php endif; ?>

<?php if ($isOwner): ?>
<section>
  <h2>Propositions reçues (<?= count($proposals) ?>)</h2>
  <?php if (!$proposals): ?><p class="muted">Aucune proposition pour l’instant.</p><?php endif; ?>
  <?php foreach ($proposals as $m): ?>
    <div class="card">
      <div class="meta"><strong><?= e($m['sender_name']) ?></strong><span><?= e(fmtDate($m['created_at'])) ?></span></div>
      <p class="prose"><?= nl2br(e($m['content'])) ?></p>
      <?php if ($p['status'] === 'open' && (int)$p['client_id'] === authId()): ?>
        <?= postBtn('project-detail.php?id=' . $id, ['action' => 'accept', 'freelancer_id' => $m['sender_id']], 'Valider cette proposition', 'btn btn-grad') ?>
      <?php elseif ((int)$p['freelancer_id'] === (int)$m['sender_id']): ?><?= badge('accepted') ?><?php endif; ?>
    </div>
  <?php endforeach; ?>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
