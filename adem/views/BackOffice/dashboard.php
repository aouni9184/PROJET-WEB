<?php
require_once __DIR__ . '/../helpers.php';
$uc  = class_exists('UserController') ? new UserController() : null;
$sc  = class_exists('ServiceController') ? new ServiceController() : null;
$pc  = class_exists('ProjectController') ? new ProjectController() : null;
$cc  = class_exists('CampaignController') ? new CampaignController() : null;
$xc  = class_exists('CollaborationController') ? new CollaborationController() : null;
$car = class_exists('CareerController') ? new CareerController() : null;
$skc = class_exists('SkillController') ? new SkillController() : null;
$lic = class_exists('LearningItemController') ? new LearningItemController() : null;
$mc  = class_exists('MessageController') ? new MessageController() : null;
$csc = class_exists('ChatSessionController') ? new ChatSessionController() : null;
$cmc = class_exists('ChatMessageController') ? new ChatMessageController() : null;

$totalUsers    = $uc ? $uc->countUsers() : 0;
$totalVolume   = $xc ? $xc->getTotalVolume() : 0;
$totalProjects = $pc ? $pc->countBy() : 0;
$doneProjects  = $pc ? ($pc->countBy('completed') + $pc->countBy('in_progress')) : 0;
$progressPct   = $totalProjects > 0 ? (int)round(($doneProjects / $totalProjects) * 100) : 0;
$pendingCount  = ($xc ? $xc->countBy(null, null, 'pending') : 0) + ($pc ? $pc->countBy('open') : 0);

$roleDist = $uc ? $uc->getRoleDistribution() : [];
$roleLabels = array_map(fn($r) => label($r['role']), $roleDist);
$roleCounts = array_map(fn($r) => (int)$r['total'], $roleDist);

$allModLinks = [
    ['Utilisateurs', 'users-liste.php', 'fa-users', $totalUsers],
    ['Services', 'services-liste.php', 'fa-briefcase', $sc ? $sc->countServices() : 0],
    ['Projets', 'projects-liste.php', 'fa-project-diagram', $totalProjects],
    ['Campagnes', 'campaigns-liste.php', 'fa-bullhorn', $cc ? count($cc->getAllCampaigns()) : 0],
    ['Collaborations', 'collaborations-liste.php', 'fa-handshake', $xc ? $xc->countBy() : 0],
    ['Sessions IA', 'chat-sessions-liste.php', 'fa-comments', $csc ? count($csc->getAllSessions()) : 0],
    ['Messages IA', 'chat-messages-liste.php', 'fa-robot', $cmc ? count($cmc->getAllChatMessages()) : 0],
    ['Métiers', 'careers-liste.php', 'fa-compass', $car ? count($car->getAllCareers()) : 0],
    ['Compétences', 'skills-liste.php', 'fa-cogs', $skc ? count($skc->getAllSkills()) : 0],
    ['Cours', 'courses-liste.php', 'fa-book', $lic ? count($lic->getAllCourses()) : 0],
    ['Challenges', 'challenges-liste.php', 'fa-trophy', $lic ? count($lic->getAllChallenges()) : 0],
    ['Messages', 'messages-liste.php', 'fa-envelope', $mc ? count($mc->getAllMessages()) : 0],
];
$links = array_values(array_filter($allModLinks, fn($l) => file_exists(__DIR__ . '/' . $l[1])));
$moduleLabels = array_column($links, 0);
$moduleCounts = array_column($links, 3);

$title = 'Tableau de bord';
require __DIR__ . '/includes/header.php';
?>

<div class="bo-page-head">
  <div>
    <p class="bo-eyebrow">Console Administration · DIGIUP</p>
    <h1>Tableau de bord</h1>
  </div>
  <div class="actions">
    <a href="users-liste.php" class="bo-btn bo-btn-ghost"><i class="fas fa-users"></i> Utilisateurs</a>
    <a href="../FrontOffice/dashboard.php" class="bo-btn bo-btn-primary"><i class="fas fa-external-link-alt"></i> Voir le Front Office</a>
  </div>
</div>

<!-- 4 Cartes KPI Executive Emerald -->
<div class="bo-kpi-grid">
  <div class="bo-kpi" style="--kpi-c:#059669;--kpi-bg:#d1fae5">
    <div>
      <div class="bo-kpi-lbl">Utilisateurs inscrits</div>
      <div class="bo-kpi-val"><?= (int)$totalUsers ?></div>
    </div>
    <div class="bo-kpi-ico"><i class="fas fa-users"></i></div>
  </div>

  <div class="bo-kpi" style="--kpi-c:#0d9488;--kpi-bg:#ccfbf1">
    <div>
      <div class="bo-kpi-lbl">Volume Collaborations</div>
      <div class="bo-kpi-val"><?= e(money($totalVolume)) ?></div>
    </div>
    <div class="bo-kpi-ico"><i class="fas fa-coins"></i></div>
  </div>

  <div class="bo-kpi" style="--kpi-c:#047857;--kpi-bg:#d1fae5">
    <div style="flex:1;min-width:0">
      <div class="bo-kpi-lbl">Projets actifs</div>
      <div class="bo-kpi-val"><?= $progressPct ?>%</div>
      <div class="bo-progress">
        <div class="bo-progress-bar" role="progressbar" style="width:<?= $progressPct ?>%" aria-valuenow="<?= $progressPct ?>" aria-valuemin="0" aria-valuemax="100"></div>
      </div>
    </div>
    <div class="bo-kpi-ico"><i class="fas fa-tasks"></i></div>
  </div>

  <div class="bo-kpi" style="--kpi-c:#d97706;--kpi-bg:#fef3c7">
    <div>
      <div class="bo-kpi-lbl">Demandes en attente</div>
      <div class="bo-kpi-val"><?= (int)$pendingCount ?></div>
    </div>
    <div class="bo-kpi-ico"><i class="fas fa-hourglass-half"></i></div>
  </div>
</div>

<!-- 2 Graphiques -->
<div class="bo-charts-grid" id="charts">
  <div class="bo-card">
    <div class="bo-card-head">
      <h2><i class="fas fa-chart-area" style="color:var(--bo-primary);margin-right:8px"></i>Aperçu des modules DIGIUP</h2>
    </div>
    <div class="bo-card-body">
      <div class="chart-area"><canvas id="digiupAreaChart"></canvas></div>
    </div>
  </div>

  <div class="bo-card">
    <div class="bo-card-head">
      <h2><i class="fas fa-chart-pie" style="color:var(--bo-teal);margin-right:8px"></i>Répartition Utilisateurs</h2>
    </div>
    <div class="bo-card-body">
      <div class="chart-pie"><canvas id="digiupPieChart"></canvas></div>
      <div class="bo-legend">
        <?php $dotColors = ['#059669', '#0d9488', '#d97706', '#334155']; ?>
        <?php foreach ($roleLabels as $i => $lbl): ?>
          <span class="bo-legend-item">
            <span class="bo-legend-dot" style="background:<?= $dotColors[$i % 4] ?>"></span>
            <?= e($lbl) ?> (<?= (int)$roleCounts[$i] ?>)
          </span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<!-- Accès CRUD rapide -->
<div class="bo-card">
  <div class="bo-card-head">
    <h2><i class="fas fa-database" style="color:var(--bo-primary);margin-right:8px"></i>Gestion des tables DIGIUP (CRUD)</h2>
  </div>
  <div class="bo-card-body">
    <div class="bo-modules-grid">
      <?php foreach ($links as [$lbl, $href, $icon, $cnt]): ?>
        <a href="<?= e($href) ?>" class="bo-mod-tile">
          <span class="bo-mod-tile-l"><i class="fas <?= e($icon) ?>"></i><?= e($lbl) ?></span>
          <span class="bo-count-pill"><?= (int)$cnt ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  if (typeof Chart === 'undefined') return;
  const ctxArea = document.getElementById('digiupAreaChart');
  if (ctxArea) {
    new Chart(ctxArea, {
      type: 'line',
      data: {
        labels: <?= json_encode($moduleLabels, JSON_UNESCAPED_UNICODE) ?>,
        datasets: [{
          label: 'Éléments',
          lineTension: 0.35,
          backgroundColor: 'rgba(5, 150, 105, 0.12)',
          borderColor: '#059669',
          borderWidth: 2.5,
          pointRadius: 4,
          pointBackgroundColor: '#059669',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2,
          pointHoverRadius: 6,
          data: <?= json_encode($moduleCounts) ?>
        }]
      },
      options: {
        maintainAspectRatio: false,
        legend: { display: false },
        scales: {
          xAxes: [{ gridLines: { display: false, drawBorder: false } }],
          yAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: '#e6eee9', zeroLineColor: '#e6eee9', drawBorder: false, borderDash: [3], zeroLineBorderDash: [3] } }]
        }
      }
    });
  }
  const ctxPie = document.getElementById('digiupPieChart');
  if (ctxPie) {
    new Chart(ctxPie, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode($roleLabels, JSON_UNESCAPED_UNICODE) ?>,
        datasets: [{
          data: <?= json_encode($roleCounts) ?>,
          backgroundColor: ['#059669', '#0d9488', '#d97706', '#334155'],
          hoverBackgroundColor: ['#047857', '#0f766e', '#b45309', '#1e293b'],
          borderWidth: 2,
          borderColor: '#ffffff'
        }]
      },
      options: {
        maintainAspectRatio: false,
        legend: { display: false },
        cutoutPercentage: 76
      }
    });
  }
});
</script>
