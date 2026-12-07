<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$cc = new CampaignController();
$xc = new CollaborationController();
$canCreate = isRole('client', 'admin');
$isCreator = isRole('creator');
$createErr = []; $createOld = ['title' => '', 'budget' => '', 'description' => ''];
$editErr = []; $editOld = []; $editId = 0;
$propErr = []; $propOld = ['price' => '', 'proposal' => '']; $propCid = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $act = $_POST['action'] ?? '';
    if ($act === 'create' && $canCreate) {
        $createOld = ['title' => trim($_POST['title'] ?? ''), 'budget' => trim($_POST['budget'] ?? ''), 'description' => trim($_POST['description'] ?? '')];
        $createErr = validateFields($_POST, ['title' => 'required|min:5|max:150', 'budget' => 'required|numeric|minval:0', 'description' => 'required|min:20|max:3000']);
        if (!$createErr) {
            $cc->addCampaign(new Campaign($createOld['title'], $createOld['description'], (float)$createOld['budget'], authId()));
            setFlash('Campagne créée.'); go('campaigns.php');
        }
    } elseif ($act === 'update' && $canCreate) {
        $editId = (int)($_POST['id'] ?? 0);
        $c = $cc->getCampaignById($editId);
        if ($c && (isRole('admin') || (int)$c['brand_id'] === authId())) {
            $editOld = ['title' => trim($_POST['title'] ?? ''), 'budget' => trim($_POST['budget'] ?? ''), 'status' => trim($_POST['status'] ?? ''), 'description' => trim($_POST['description'] ?? '')];
            $editErr = validateFields($_POST, ['title' => 'required|min:5|max:150', 'budget' => 'required|numeric|minval:0', 'status' => 'required|in:open,closed', 'description' => 'required|min:20|max:3000']);
            if (!$editErr) {
                $cc->updateCampaign(new Campaign($editOld['title'], $editOld['description'], (float)$editOld['budget'], (int)$c['brand_id'], $editOld['status']), $editId);
                setFlash('Campagne mise à jour.'); go('campaigns.php');
            }
        }
    } elseif ($act === 'setStatus' && $canCreate) {
        $id = (int)($_POST['id'] ?? 0); $st = $_POST['status'] ?? '';
        $c = $cc->getCampaignById($id);
        if ($c && in_array($st, Campaign::STATUSES, true) && (isRole('admin') || (int)$c['brand_id'] === authId())) {
            $cc->setStatus($id, $st); setFlash('Campagne mise à jour.');
        }
        go('campaigns.php');
    } elseif ($act === 'delete' && $canCreate) {
        $id = (int)($_POST['id'] ?? 0); $c = $cc->getCampaignById($id);
        if ($c && (isRole('admin') || (int)$c['brand_id'] === authId())) {
            $cc->deleteCampaign($id); setFlash('Campagne supprimée.');
        }
        go('campaigns.php');
    } elseif ($act === 'propose' && $isCreator) {
        $propCid = (int)($_POST['campaign_id'] ?? 0);
        $c = $cc->getCampaignById($propCid);
        $propOld = ['price' => trim($_POST['price'] ?? ''), 'proposal' => trim($_POST['proposal'] ?? '')];
        $propErr = validateFields($_POST, ['price' => 'required|numeric|minval:0', 'proposal' => 'required|min:20|max:2000']);
        if ($c && $c['status'] === 'open' && !$xc->exists($propCid, authId()) && !$propErr) {
            $xc->addCollaboration(new Collaboration($propCid, authId(), $propOld['proposal'], (float)$propOld['price']));
            setFlash('Proposition envoyée à la marque.'); go('collaborations.php');
        }
    }
}

$mine = isRole('client') ? $cc->getByBrand(authId()) : (isRole('admin') ? $cc->getAllCampaigns() : []);
$open = $cc->getOpenCampaigns();
$proposed = $isCreator ? array_map('intval', array_column($xc->getForCreator(authId()), 'campaign_id')) : [];
$title = 'Campagnes';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><div><p class="eyebrow">{ Creator Economy }</p><h1>Campagnes</h1></div></div>

<?php if ($canCreate): ?>
<details class="card" <?= $createErr ? 'open' : '' ?>>
  <summary class="btn btn-grad">+ Créer une campagne</summary>
  <form method="post" data-validate-form novalidate class="mt">
    <?php token(); ?><input type="hidden" name="action" value="create">
    <?php field('title', 'Titre', $createOld, 'required|min:5|max:150', $createErr); ?>
    <?php field('budget', 'Budget (TND)', $createOld, 'required|numeric|minval:0', $createErr); ?>
    <?php textareaField('description', 'Description (20 caractères min)', $createOld, 'required|min:20|max:3000', $createErr); ?>
    <button class="btn btn-grad" type="submit">Créer la campagne</button>
  </form>
</details>

<?php if ($mine): ?>
<h2>Mes campagnes</h2>
<div class="grid">
<?php foreach ($mine as $c): $isEd = ($editId === (int)$c['id'] && $editErr); $v = $isEd ? $editOld : $c; ?>
  <article class="card">
    <?= badge($c['status']) ?><h3><?= e($c['title']) ?></h3>
    <div class="meta"><strong><?= e(money($c['budget'])) ?></strong><span><?= (int)$c['proposals'] ?> proposition(s)</span></div>
    <div class="actions">
      <?= postBtn('campaigns.php', ['action' => 'setStatus', 'id' => $c['id'], 'status' => $c['status'] === 'open' ? 'closed' : 'open'], $c['status'] === 'open' ? 'Clôturer' : 'Rouvrir', 'btn') ?>
      <?= postBtn('campaigns.php', ['action' => 'delete', 'id' => $c['id']], 'Supprimer', 'btn danger', 'Supprimer cette campagne ?') ?>
    </div>
    <details class="mt" <?= $isEd ? 'open' : '' ?>>
      <summary class="btn">Modifier</summary>
      <form method="post" data-validate-form novalidate class="mt">
        <?php token(); ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
        <?php field('title', 'Titre', $v, 'required|min:5|max:150', $isEd ? $editErr : []); ?>
        <?php field('budget', 'Budget (TND)', $v, 'required|numeric|minval:0', $isEd ? $editErr : []); ?>
        <?php selectField('status', 'Statut', ['open' => 'Ouvert', 'closed' => 'Clôturée'], $v['status'], 'required|in:open,closed', $isEd ? $editErr : [], false); ?>
        <?php textareaField('description', 'Description', $v, 'required|min:20|max:3000', $isEd ? $editErr : [], 3); ?>
        <button class="btn btn-grad" type="submit">Enregistrer</button>
      </form>
    </details>
  </article>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<h2>Campagnes ouvertes</h2>
<?php if (!$open): ?><p class="muted">Aucune campagne ouverte.</p><?php endif; ?>
<div class="grid g2">
<?php foreach ($open as $c): $isPr = ($propCid === (int)$c['id'] && $propErr); ?>
  <article class="card">
    <p class="cat" style="color:var(--c-creator)"><?= e($c['brand_name']) ?></p>
    <h3><?= e($c['title']) ?></h3>
    <p class="muted"><?= nl2br(e($c['description'])) ?></p>
    <div class="meta"><strong>Budget : <?= e(money($c['budget'])) ?></strong></div>
    <?php if ($isCreator): ?>
      <?php if (in_array((int)$c['id'], $proposed, true)): ?><?= badge('pending') ?> <small class="muted">Proposition envoyée</small>
      <?php else: ?>
      <details class="mt" <?= $isPr ? 'open' : '' ?>><summary class="btn btn-grad">Proposer ma collaboration</summary>
        <form method="post" data-validate-form novalidate class="mt">
          <?php token(); ?><input type="hidden" name="action" value="propose"><input type="hidden" name="campaign_id" value="<?= (int)$c['id'] ?>">
          <?php field('price', 'Votre tarif (TND)', $isPr ? $propOld : [], 'required|numeric|minval:0', $isPr ? $propErr : []); ?>
          <?php textareaField('proposal', 'Votre proposition (20 caractères min)', $isPr ? $propOld : [], 'required|min:20|max:2000', $isPr ? $propErr : [], 3); ?>
          <button class="btn btn-grad" type="submit">Envoyer</button>
        </form>
      </details>
      <?php endif; ?>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
