<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$cc = new CareerController();
$q = trim((string)($_GET['q'] ?? ''));
$demand = trim((string)($_GET['demand'] ?? ''));
$careers = $cc->getAllCareers($q, $demand);
$demandOpts = array_combine(Career::DEMAND_LEVELS, array_map('label', Career::DEMAND_LEVELS));
$title = 'Future Jobs Explorer';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div><p class="eyebrow">{ Future Jobs Explorer }</p><h1>Métiers du numérique</h1></div>
  <a class="btn" href="skills.php">Voir les compétences</a>
</div>
<form class="filters panel" method="get">
  <?php field('q', 'Rechercher un métier', ['q' => $q]); ?>
  <?php selectField('demand', 'Demande', $demandOpts, $demand, '', [], true); ?>
  <button class="btn" type="submit">Filtrer</button>
</form>
<?php if (!$careers): ?><p class="muted">Aucun métier trouvé.</p><?php endif; ?>
<div class="grid">
<?php foreach ($careers as $c): ?>
  <article class="card">
    <?= badge($c['demand_level'], 'demand-' . $c['demand_level']) ?>
    <h3><a href="career-detail.php?id=<?= (int)$c['id'] ?>"><?= e($c['title']) ?></a></h3>
    <p class="muted"><?= e(excerpt($c['description'])) ?></p>
    <div class="meta"><span><?= (int)$c['skill_count'] ?> compétence(s)</span><a href="career-detail.php?id=<?= (int)$c['id'] ?>">Découvrir →</a></div>
  </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
