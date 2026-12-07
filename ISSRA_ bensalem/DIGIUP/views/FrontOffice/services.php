<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$sc = new ServiceController();
$canCreate = isRole('freelancer', 'admin');
$errors = []; $old = ['title' => '', 'category' => 'Développement web', 'price' => '', 'description' => '']; $msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $act = $_POST['action'] ?? '';
    if ($act === 'create' && $canCreate) {
        $old = ['title' => trim($_POST['title'] ?? ''), 'category' => trim($_POST['category'] ?? ''), 'price' => trim($_POST['price'] ?? ''), 'description' => trim($_POST['description'] ?? '')];
        $errors = validateFields($_POST, ['title' => 'required|min:5|max:150', 'category' => 'required|min:2|max:60', 'price' => 'required|numeric|minval:0', 'description' => 'required|min:20|max:3000']);
        if (!$errors) {
            $id = $sc->addService(new Service($old['title'], $old['description'], (float)$old['price'], $old['category'], authId()));
            setFlash('Service publié.');
            go('service-detail.php?id=' . $id);
        }
    } elseif ($act === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $s = $sc->getServiceById($id);
        if ($s && (isRole('admin') || (int)$s['freelancer_id'] === authId())) {
            $sc->deleteService($id);
            setFlash('Service supprimé.');
        } else setFlash('Action non autorisée.', 'error');
        go('services.php');
    }
}

$q = trim((string)($_GET['q'] ?? ''));
$cat = trim((string)($_GET['cat'] ?? ''));
$services = $sc->getAllServices($q, $cat);
$categories = $sc->getCategories();
$title = 'Services';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><div><p class="eyebrow">{ Freelance Zone }</p><h1>Services</h1></div></div>

<?php if ($canCreate): ?>
<details class="card" <?= $errors ? 'open' : '' ?>>
  <summary class="btn btn-grad">+ Publier un service</summary>
  <form method="post" data-validate-form novalidate class="mt">
    <?php token(); ?><input type="hidden" name="action" value="create">
    <?php field('title', 'Titre', $old, 'required|min:5|max:150', $errors); ?>
    <?php field('category', 'Catégorie', $old, 'required|min:2|max:60', $errors); ?>
    <?php field('price', 'Prix (TND)', $old, 'required|numeric|minval:0', $errors); ?>
    <?php textareaField('description', 'Description (20 caractères min)', $old, 'required|min:20|max:3000', $errors); ?>
    <button class="btn btn-grad" type="submit">Publier</button>
  </form>
</details>
<?php endif; ?>

<form class="filters panel" method="get">
  <?php field('q', 'Rechercher', ['q' => $q]); ?>
  <?php selectField('cat', 'Catégorie', array_combine($categories, $categories), $cat, '', [], true); ?>
  <button class="btn" type="submit">Filtrer</button>
</form>

<?php if (!$services): ?><p class="muted">Aucun service ne correspond à votre recherche.</p><?php endif; ?>
<div class="grid">
<?php foreach ($services as $s): $own = isRole('admin') || (int)$s['freelancer_id'] === authId(); ?>
  <article class="card">
    <p class="cat" style="color:var(--c-freelance)"><?= e($s['category']) ?></p>
    <h3><a href="service-detail.php?id=<?= (int)$s['id'] ?>"><?= e($s['title']) ?></a></h3>
    <p class="muted"><?= e(excerpt($s['description'])) ?></p>
    <div class="meta"><span>par <?= e($s['freelancer_name']) ?></span><strong><?= e(money($s['price'])) ?></strong></div>
    <?php if ($own): ?>
      <div class="actions">
        <a class="btn" href="service-detail.php?id=<?= (int)$s['id'] ?>">Modifier</a>
        <?= postBtn('services.php', ['action' => 'delete', 'id' => $s['id']], 'Supprimer', 'btn danger', 'Supprimer ce service ?') ?>
      </div>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
