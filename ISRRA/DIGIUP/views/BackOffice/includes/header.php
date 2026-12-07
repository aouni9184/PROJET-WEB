<?php
requireAdmin();
$auth = authUser();
$cur = basename($_SERVER['PHP_SELF'] ?? '');
$flash = pullFlash();
$pendingCollab = class_exists('CollaborationController') ? (new CollaborationController())->countBy(null, null, 'pending') : 0;
$unreadMsg = class_exists('MessageController') ? (new MessageController())->countUnread(authId()) : 0;
$initials = strtoupper(mb_substr(trim((string)($auth['name'] ?? 'A')), 0, 2));
$isFreelance = str_starts_with($cur, 'user') || str_starts_with($cur, 'service') || str_starts_with($cur, 'project');
$isCreator   = str_starts_with($cur, 'campaign') || str_starts_with($cur, 'collaboration') || str_starts_with($cur, 'message');
$isAssistant = str_starts_with($cur, 'chat-');
$isLearn     = str_starts_with($cur, 'career') || str_starts_with($cur, 'skill') || str_starts_with($cur, 'course') || str_starts_with($cur, 'challenge');
$boHas = fn(string $f): bool => file_exists(__DIR__ . '/../' . $f);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?= e(($title ?? '') ? $title . ' – Console ' . APP_NAME : 'Console – ' . APP_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="../assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="../assets/css/back.css?v=<?= (int)@filemtime(__DIR__ . '/../../assets/css/back.css') ?>" rel="stylesheet">
</head>
<body class="bo-body">
<div class="bo-backdrop" data-bo-close></div>
<div class="bo-shell">

  <!-- Sidebar Executive Dark Emerald -->
  <aside class="bo-sidebar" id="bo-sidebar" aria-label="Navigation administration">
    <a class="bo-brand" href="dashboard.php">
      <span class="bo-brand-mark"><i class="fas fa-layer-group"></i></span>
      <span class="bo-brand-text">
        <strong>DIGIUP</strong>
        <span>Admin Console</span>
      </span>
    </a>

    <nav class="bo-nav-scroll">
      <div class="bo-nav-label">Pilotage</div>
      <a class="bo-nav-link <?= $cur === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
        <i class="fas fa-chart-line bo-ico"></i>
        <span>Tableau de bord</span>
      </a>
      <a class="bo-nav-link" href="dashboard.php#charts">
        <i class="fas fa-chart-pie bo-ico"></i>
        <span>Analytiques</span>
      </a>

      <div class="bo-nav-label">Modules Métier</div>

      <?php if ($boHas('users-liste.php') || $boHas('services-liste.php') || $boHas('projects-liste.php')): ?>
      <div class="bo-group <?= $isFreelance ? 'is-open' : '' ?>">
        <button type="button" class="bo-group-btn" data-bo-group>
          <i class="fas fa-briefcase bo-ico"></i>
          <span>Utilisateurs &amp; Freelance</span>
          <i class="fas fa-chevron-right bo-chev"></i>
        </button>
        <div class="bo-group-items">
          <?php if ($boHas('users-liste.php')): ?><a class="bo-sub-link <?= str_starts_with($cur, 'user') ? 'active' : '' ?>" href="users-liste.php">Utilisateurs</a><?php endif; ?>
          <?php if ($boHas('services-liste.php')): ?><a class="bo-sub-link <?= str_starts_with($cur, 'service') ? 'active' : '' ?>" href="services-liste.php">Services</a><?php endif; ?>
          <?php if ($boHas('projects-liste.php')): ?><a class="bo-sub-link <?= str_starts_with($cur, 'project') ? 'active' : '' ?>" href="projects-liste.php">Projets</a><?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($boHas('campaigns-liste.php') || $boHas('collaborations-liste.php') || $boHas('messages-liste.php')): ?>
      <div class="bo-group <?= $isCreator ? 'is-open' : '' ?>">
        <button type="button" class="bo-group-btn" data-bo-group>
          <i class="fas fa-bullhorn bo-ico"></i>
          <span>Creator &amp; Messages</span>
          <i class="fas fa-chevron-right bo-chev"></i>
        </button>
        <div class="bo-group-items">
          <?php if ($boHas('campaigns-liste.php')): ?><a class="bo-sub-link <?= str_starts_with($cur, 'campaign') ? 'active' : '' ?>" href="campaigns-liste.php">Campagnes</a><?php endif; ?>
          <?php if ($boHas('collaborations-liste.php')): ?>
          <a class="bo-sub-link <?= str_starts_with($cur, 'collaboration') ? 'active' : '' ?>" href="collaborations-liste.php">
            <span>Collaborations</span>
            <?php if ($pendingCollab > 0): ?><span class="bo-nav-pill"><?= (int)$pendingCollab ?></span><?php endif; ?>
          </a>
          <?php endif; ?>
          <?php if ($boHas('messages-liste.php')): ?>
          <a class="bo-sub-link <?= str_starts_with($cur, 'message') ? 'active' : '' ?>" href="messages-liste.php">
            <span>Messages</span>
            <?php if ($unreadMsg > 0): ?><span class="bo-nav-pill"><?= (int)$unreadMsg ?></span><?php endif; ?>
          </a>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($boHas('chat-sessions-liste.php') || $boHas('chat-messages-liste.php')): ?>
      <div class="bo-group <?= $isAssistant ? 'is-open' : '' ?>">
        <button type="button" class="bo-group-btn" data-bo-group>
          <i class="fas fa-robot bo-ico"></i>
          <span>Assistant IA</span>
          <i class="fas fa-chevron-right bo-chev"></i>
        </button>
        <div class="bo-group-items">
          <?php if ($boHas('chat-sessions-liste.php')): ?><a class="bo-sub-link <?= str_starts_with($cur, 'chat-session') ? 'active' : '' ?>" href="chat-sessions-liste.php">Sessions de chat</a><?php endif; ?>
          <?php if ($boHas('chat-messages-liste.php')): ?><a class="bo-sub-link <?= str_starts_with($cur, 'chat-message') ? 'active' : '' ?>" href="chat-messages-liste.php">Messages IA</a><?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($boHas('careers-liste.php') || $boHas('skills-liste.php') || $boHas('courses-liste.php') || $boHas('challenges-liste.php')): ?>
      <div class="bo-group <?= $isLearn ? 'is-open' : '' ?>">
        <button type="button" class="bo-group-btn" data-bo-group>
          <i class="fas fa-graduation-cap bo-ico"></i>
          <span>Carrières &amp; Learn</span>
          <i class="fas fa-chevron-right bo-chev"></i>
        </button>
        <div class="bo-group-items">
          <?php if ($boHas('careers-liste.php')): ?><a class="bo-sub-link <?= str_starts_with($cur, 'career') ? 'active' : '' ?>" href="careers-liste.php">Métiers</a><?php endif; ?>
          <?php if ($boHas('skills-liste.php')): ?><a class="bo-sub-link <?= str_starts_with($cur, 'skill') ? 'active' : '' ?>" href="skills-liste.php">Compétences</a><?php endif; ?>
          <?php if ($boHas('courses-liste.php')): ?><a class="bo-sub-link <?= str_starts_with($cur, 'course') ? 'active' : '' ?>" href="courses-liste.php">Cours</a><?php endif; ?>
          <?php if ($boHas('challenges-liste.php')): ?><a class="bo-sub-link <?= str_starts_with($cur, 'challenge') ? 'active' : '' ?>" href="challenges-liste.php">Challenges</a><?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
    </nav>

    <div class="bo-side-footer">
      <a class="bo-front-cta" href="../FrontOffice/dashboard.php">
        <i class="fas fa-external-link-alt"></i>
        <span>Ouvrir le Front Office</span>
      </a>
    </div>
  </aside>

  <!-- Main Column -->
  <div class="bo-main-wrap">
    <header class="bo-topbar">
      <button type="button" class="bo-icon-btn" data-bo-toggle aria-label="Réduire ou ouvrir le menu">
        <i class="fas fa-bars"></i>
      </button>

      <div class="bo-crumb">
        <span>Console</span>
        <i class="fas fa-chevron-right" style="font-size:10px"></i>
        <strong><?= e($title ?? 'Administration') ?></strong>
      </div>

      <?php
      $searchTarget = 'users-liste.php';
      foreach (['users-liste.php', 'services-liste.php', 'campaigns-liste.php', 'chat-sessions-liste.php', 'careers-liste.php', 'courses-liste.php'] as $_st) {
          if ($boHas($_st)) { $searchTarget = $_st; break; }
      }
      ?>
      <form class="bo-top-search" method="get" action="<?= e($searchTarget) ?>">
        <input type="text" name="q" placeholder="Rechercher..." value="<?= e($_GET['q'] ?? '') ?>">
        <button type="submit" aria-label="Rechercher"><i class="fas fa-search"></i></button>
      </form>

      <div class="bo-top-actions">
        <?php if ($boHas('collaborations-liste.php')): ?>
        <a class="bo-icon-btn" href="collaborations-liste.php" title="Collaborations en attente">
          <i class="fas fa-bell"></i>
          <?php if ($pendingCollab > 0): ?><span class="bo-dot-badge"><?= (int)$pendingCollab ?></span><?php endif; ?>
        </a>
        <?php endif; ?>
        <?php if ($boHas('messages-liste.php')): ?>
        <a class="bo-icon-btn" href="messages-liste.php" title="Messages">
          <i class="fas fa-envelope"></i>
          <?php if ($unreadMsg > 0): ?><span class="bo-dot-badge"><?= (int)$unreadMsg ?></span><?php endif; ?>
        </a>
        <?php endif; ?>

        <div class="bo-user-menu" data-bo-user-menu>
          <button type="button" class="bo-user-trigger" data-bo-user-btn>
            <span class="bo-avatar"><?= e($initials) ?></span>
            <span><?= e($auth['name']) ?></span>
            <i class="fas fa-chevron-down" style="font-size:10px;opacity:.6"></i>
          </button>
          <div class="bo-dropdown">
            <?php if (file_exists(__DIR__ . '/../../FrontOffice/profile.php')): ?><a class="bo-drop-item" href="../FrontOffice/profile.php"><i class="fas fa-user"></i> Mon profil</a><?php endif; ?>
            <a class="bo-drop-item" href="../FrontOffice/dashboard.php"><i class="fas fa-globe"></i> Front Office</a>
            <div class="bo-drop-sep"></div>
            <form method="post" action="../FrontOffice/logout.php" style="padding:4px">
              <?php token(); ?>
              <button type="submit" class="bo-btn bo-btn-sm bo-btn-danger bo-btn-block">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
              </button>
            </form>
          </div>
        </div>
      </div>
    </header>

    <main class="bo-content">
      <?php if ($flash): ?>
        <div class="bo-alert bo-alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>" role="alert">
          <span>
            <i class="fas <?= $flash['type'] === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>" style="margin-right:8px"></i>
            <?= e($flash['msg']) ?>
          </span>
          <button type="button" class="bo-alert-close" data-bo-alert-close aria-label="Fermer">&times;</button>
        </div>
      <?php endif; ?>
