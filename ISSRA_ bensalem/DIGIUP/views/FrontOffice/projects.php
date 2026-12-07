<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$pc = new ProjectController();
$canCreate = isRole('client', 'admin');
$errors = []; $old = ['title' => '', 'budget_min' => '', 'budget_max' => '', 'description' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $canCreate) {
    verify();
    $old = ['title' => trim($_POST['title'] ?? ''), 'budget_min' => trim($_POST['budget_min'] ?? ''), 'budget_max' => trim($_POST['budget_max'] ?? ''), 'description' => trim($_POST['description'] ?? '')];
    $errors = validateFields($_POST, [
        'title' => 'required|min:5|max:150',
        'budget_min' => 'required|numeric|minval:0',
        'budget_max' => 'required|numeric|minval:0|gte_field:budget_min',
        'description' => 'required|min:20|max:3000',
    ]);
    if (!$errors) {
        $id = $pc->addProject(new Project($old['title'], $old['description'], (float)$old['budget_min'], (float)$old['budget_max'], authId()));
        setFlash('Projet publié.');
        go('project-detail.php?id=' . $id);
    }
}

$q = trim((string)($_GET['q'] ?? ''));
$mine = isRole('client') ? $pc->getByClient(authId()) : (isRole('freelancer') ? $pc->getByFreelancer(authId()) : []);
$open = $pc->getOpenProjects($q);
$title = 'Projets';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><div><p class="eyebrow">{ Freelance Zone }</p><h1>Projets</h1></div></div>

<?php if ($canCreate): ?>
<details class="card" <?= $errors ? 'open' : '' ?>>
  <summary class="btn btn-grad">+ Publier un projet</summary>
  <form method="post" data-validate-form novalidate class="mt">
    <?php token(); ?>
    <?php field('title', 'Titre', $old, 'required|min:5|max:150', $errors); ?>
    <div class="row2">
      <?php field('budget_min', 'Budget minimum (TND)', $old, 'required|numeric|minval:0', $errors); ?>
      <?php field('budget_max', 'Budget maximum (TND)', $old, 'required|numeric|minval:0|gte_field:budget_min', $errors); ?>
    </div>
    <?php textareaField('description', 'Description (20 caractères min)', $old, 'required|min:20|max:3000', $errors); ?>
    <button class="btn btn-grad" type="submit">Publier</button>
  </form>
</details>
<?php endif; ?>

<?php if ($mine): ?>
<h2><?= isRole('client') ? 'Mes projets' : 'Mes projets en cours' ?></h2>
<div class="grid">
<?php foreach ($mine as $p): ?>
  <a class="card mod-card" href="project-detail.php?id=<?= (int)$p['id'] ?>">
    <?= badge($p['status']) ?><h3><?= e($p['title']) ?></h3>
    <div class="meta"><span><?= e(money($p['budget_min'])) ?> – <?= e(money($p['budget_max'])) ?></span></div>
  </a>
<?php endforeach; ?>
</div>
<?php endif; ?>

<h2>Projets ouverts</h2>
<form class="filters panel" method="get">
  <?php field('q', 'Rechercher un projet', ['q' => $q]); ?>
  <button class="btn" type="submit">Rechercher</button>
</form>
<?php if (!$open): ?><p class="muted">Aucun projet ouvert pour le moment.</p><?php endif; ?>
<div class="grid">
<?php foreach ($open as $p): ?>
  <article class="card">
    <p class="cat" style="color:var(--c-freelance)">par <?= e($p['client_name']) ?></p>
    <h3><a href="project-detail.php?id=<?= (int)$p['id'] ?>"><?= e($p['title']) ?></a></h3>
    <p class="muted"><?= e(excerpt($p['description'])) ?></p>
    <div class="meta"><strong><?= e(money($p['budget_min'])) ?> – <?= e(money($p['budget_max'])) ?></strong></div>
  </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
