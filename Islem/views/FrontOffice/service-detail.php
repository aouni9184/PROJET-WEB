<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$sc = new ServiceController();
$mc = class_exists('MessageController') ? new MessageController() : null;
$id = (int)($_GET['id'] ?? 0);
$s = $sc->getServiceById($id);
if (!$s) { http_response_code(404); exit('Service introuvable'); }
$canManage = isRole('admin') || (int)$s['freelancer_id'] === authId();
$canMessage = $mc && (int)$s['freelancer_id'] !== authId();

$editErr = []; $editOld = $s; $msgErr = []; $msgOld = ['content' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $act = $_POST['action'] ?? '';
    if ($act === 'update' && $canManage) {
        $editOld = ['title' => trim($_POST['title'] ?? ''), 'category' => trim($_POST['category'] ?? ''), 'price' => trim($_POST['price'] ?? ''), 'description' => trim($_POST['description'] ?? '')];
        $editErr = validateFields($_POST, ['title' => 'required|min:5|max:150', 'category' => 'required|min:2|max:60', 'price' => 'required|numeric|minval:0', 'description' => 'required|min:20|max:3000']);
        if (!$editErr) {
            $sc->updateService(new Service($editOld['title'], $editOld['description'], (float)$editOld['price'], $editOld['category'], (int)$s['freelancer_id']), $id);
            setFlash('Service modifié.');
            go('service-detail.php?id=' . $id);
        }
    } elseif ($act === 'delete' && $canManage) {
        $sc->deleteService($id);
        setFlash('Service supprimé.');
        go('services.php');
    } elseif ($act === 'message' && $canMessage) {
        $msgOld = ['content' => trim($_POST['content'] ?? '')];
        $msgErr = validateFields($_POST, ['content' => 'required|min:2|max:2000']);
        if (!$msgErr) {
            $mc->addMessage(new Message(authId(), (int)$s['freelancer_id'], $msgOld['content']));
            setFlash('Message envoyé à ' . $s['freelancer_name'] . '.');
            go('service-detail.php?id=' . $id);
        }
    }
}
$title = $s['title'];
require __DIR__ . '/includes/header.php';
?>
<p><a href="services.php">← Retour aux services</a></p>
<article class="card">
  <p class="cat" style="color:var(--c-freelance)"><?= e($s['category']) ?></p>
  <h1><?= e($s['title']) ?></h1>
  <p class="meta"><span>Proposé par <strong><?= e($s['freelancer_name']) ?></strong></span><span><?= e(fmtDate($s['created_at'])) ?></span></p>
  <p class="price"><?= e(money($s['price'])) ?></p>
  <p class="prose"><?= nl2br(e($s['description'])) ?></p>

  <?php if ($canManage): ?>
    <details class="mt" <?= $editErr ? 'open' : '' ?>>
      <summary class="btn">Modifier ce service</summary>
      <form method="post" data-validate-form novalidate class="mt">
        <?php token(); ?><input type="hidden" name="action" value="update">
        <?php field('title', 'Titre', $editOld, 'required|min:5|max:150', $editErr); ?>
        <?php field('category', 'Catégorie', $editOld, 'required|min:2|max:60', $editErr); ?>
        <?php field('price', 'Prix (TND)', $editOld, 'required|numeric|minval:0', $editErr); ?>
        <?php textareaField('description', 'Description', $editOld, 'required|min:20|max:3000', $editErr); ?>
        <button class="btn btn-grad" type="submit">Enregistrer</button>
      </form>
    </details>
    <div class="actions"><?= postBtn('service-detail.php?id=' . (int)$s['id'], ['action' => 'delete'], 'Supprimer ce service', 'btn danger', 'Supprimer ce service ?') ?></div>
  <?php endif; ?>

  <?php if ($canMessage): ?>
    <form method="post" data-validate-form novalidate class="mt">
      <?php token(); ?><input type="hidden" name="action" value="message">
      <?php textareaField('content', 'Contacter ' . $s['freelancer_name'], $msgOld, 'required|min:2|max:2000', $msgErr, 3); ?>
      <button class="btn btn-grad" type="submit">Envoyer le message</button>
    </form>
  <?php endif; ?>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
