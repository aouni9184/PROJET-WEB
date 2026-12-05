<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$id = authId(); $role = authRole();
$sc = class_exists('ServiceController') ? new ServiceController() : null;
$pc = class_exists('ProjectController') ? new ProjectController() : null;
$cc = class_exists('CampaignController') ? new CampaignController() : null;
$xc = class_exists('CollaborationController') ? new CollaborationController() : null;
$lpc = class_exists('LearningProgressController') ? new LearningProgressController() : null;
$mc = class_exists('MessageController') ? new MessageController() : null;
$xp = $lpc ? $lpc->getXp($id) : 0;
$courses = $lpc ? $lpc->countEnrolled($id) : 0;
$unread = $mc ? $mc->countUnread($id) : 0;
$mods = array_filter(modules(), fn($m) => file_exists(__DIR__ . '/' . $m['page']));

$stats = match ($role) {
    'admin' => [
        ['Utilisateurs', (new UserController())->countUsers(), 'var(--c-assistant)'],
        ['Services', $sc ? $sc->countServices() : 0, 'var(--c-freelance)'],
        ['Projets ouverts', $pc ? $pc->countBy('open') : 0, 'var(--c-freelance)'],
        ['Campagnes ouvertes', $cc ? $cc->countCampaigns() : 0, 'var(--c-creator)'],
    ],
    'freelancer' => [
        ['Mes services', $sc ? $sc->countServices($id) : 0, 'var(--c-freelance)'],
        ['Projets ouverts', $pc ? $pc->countBy('open') : 0, 'var(--c-freelance)'],
        ['Mes projets en cours', $pc ? $pc->countBy('in_progress', null, $id) : 0, 'var(--c-careers)'],
        ['Mes propositions', $mc ? $mc->countProposalsBy($id) : 0, 'var(--c-assistant)'],
    ],
    'client' => [
        ['Mes projets', $pc ? $pc->countBy(null, $id) : 0, 'var(--c-freelance)'],
        ['Mes campagnes', $cc ? $cc->countCampaigns($id) : 0, 'var(--c-creator)'],
        ['Propositions à traiter', $xc ? $xc->countBy(null, $id, 'pending') : 0, 'var(--c-creator)'],
        ['Messages non lus', $unread, 'var(--c-assistant)'],
    ],
    default => [
        ['Campagnes ouvertes', $cc ? $cc->countCampaigns() : 0, 'var(--c-creator)'],
        ['Mes collaborations', $xc ? $xc->countBy($id) : 0, 'var(--c-creator)'],
        ['Gains encaissés', money($xc ? $xc->getEarnings($id) : 0), 'var(--c-freelance)'],
        ['Points XP', $xp, 'var(--c-learn)'],
    ],
};
if ($role !== 'creator') $stats[] = ['Points XP', $xp, 'var(--c-learn)'];
$stats[] = ['Cours suivis', $courses, 'var(--c-learn)'];

$allowed = array_values(array_filter([
    'admin' => array_keys($mods),
    'freelancer' => ['freelance', 'assistant', 'careers', 'learn'],
    'client' => ['freelance', 'creator'],
    'creator' => ['creator', 'assistant', 'careers', 'learn'],
][$role] ?? ['freelance', 'assistant', 'careers', 'learn'], fn($k) => isset($mods[$k])));

$next = [
    'admin' => ['Accéder au Back Office', '../BackOffice/dashboard.php'],
    'freelancer' => ['Publier un service', file_exists(__DIR__ . '/services.php') ? 'services.php' : 'dashboard.php'],
    'client' => ['Publier un projet', file_exists(__DIR__ . '/projects.php') ? 'projects.php' : 'dashboard.php'],
    'creator' => ['Voir les campagnes ouvertes', file_exists(__DIR__ . '/campaigns.php') ? 'campaigns.php' : 'dashboard.php'],
][$role] ?? ['Explorer', 'dashboard.php'];

$title = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div><p class="eyebrow">{ Front Office · <?= e(label($role)) ?> }</p><h1>Bonjour, <?= e(authUser()['name']) ?></h1></div>
  <a class="btn btn-grad" href="<?= e($next[1]) ?>"><?= e($next[0]) ?></a>
</div>
<div class="grid">
  <?php foreach ($stats as [$l, $v, $c]): ?>
    <div class="card stat" style="--c:<?= e($c) ?>"><div class="stat-v"><?= e($v) ?></div><p class="muted"><?= e($l) ?></p></div>
  <?php endforeach; ?>
</div>
<?php if ($unread > 0): ?><p class="notice">Vous avez <?= (int)$unread ?> message(s) non lu(s). <a href="messages.php">Ouvrir la messagerie</a></p><?php endif; ?>
<h2 class="mt">Vos espaces</h2>
<div class="grid">
  <?php foreach ($allowed as $k): $m = $mods[$k]; ?>
    <a class="card mod-card" href="<?= e($m['page']) ?>" style="--c:<?= e($m['color']) ?>">
      <p class="cat" style="color:<?= e($m['color']) ?>"><?= e($m['name']) ?></p>
      <p class="muted"><?= e($m['tag']) ?></p>
    </a>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
