<?php
$auth = authUser();
$cur = basename($_SERVER['PHP_SELF'] ?? '');
$flash = pullFlash();
$unread = ($auth && class_exists('MessageController')) ? (new MessageController())->countUnread(authId()) : 0;
$foHas = fn(string $f): bool => file_exists(__DIR__ . '/../' . $f);
$isFreelance = str_starts_with($cur, 'service') || str_starts_with($cur, 'project');
$isCreator   = in_array($cur, ['campaigns.php', 'collaborations.php'], true);
$isLearn     = str_starts_with($cur, 'career') || $cur === 'skills.php' || str_starts_with($cur, 'course') || $cur === 'challenges.php';
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(($title ?? '') ? $title . ' – ' . APP_NAME : APP_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="../assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/front.css?v=<?= (int)@filemtime(__DIR__ . '/../../assets/css/front.css') ?>">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= $auth ? 'dashboard.php' : 'index.php' ?>">
    <span class="brand-mark"><i class="fas fa-rocket"></i></span>
    DIGI<span>UP</span>
  </a>
  <button type="button" class="nav-toggle" data-nav-toggle="front-nav" aria-label="Menu"><i class="fas fa-bars"></i></button>
  <nav class="top-nav" id="front-nav">
    <?php if (!$auth): ?>
      <a href="index.php" class="<?= $cur === 'index.php' ? 'active' : '' ?>">Accueil</a>
      <a href="index.php#modules">Modules</a>
      <a href="index.php#avantages">Avantages</a>
      <div class="nav-right">
        <a href="login.php" class="pill <?= $cur === 'login.php' ? 'active' : '' ?>"><i class="fas fa-sign-in-alt"></i> Connexion</a>
        <a href="register.php" class="pill pill-grad"><i class="fas fa-user-plus"></i> Créer un compte</a>
      </div>
    <?php else: ?>
      <a href="dashboard.php" class="<?= $cur === 'dashboard.php' ? 'active' : '' ?>"><i class="fas fa-th-large"></i> Dashboard</a>

      <?php if ($foHas('services.php') || $foHas('projects.php')): ?>
      <div class="nav-drop <?= $isFreelance ? 'active' : '' ?>">
        <button type="button" class="nav-trigger" data-drop-toggle><i class="fas fa-briefcase"></i> Freelance <i class="fas fa-chevron-down" style="font-size:10px"></i></button>
        <div class="nav-menu">
          <?php if ($foHas('services.php')): ?><a href="services.php" class="<?= str_starts_with($cur, 'service') ? 'active' : '' ?>"><i class="fas fa-tags"></i> Services</a><?php endif; ?>
          <?php if ($foHas('projects.php')): ?><a href="projects.php" class="<?= str_starts_with($cur, 'project') ? 'active' : '' ?>"><i class="fas fa-folder-open"></i> Projets</a><?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if (isRole('client', 'creator', 'admin') && ($foHas('campaigns.php') || $foHas('collaborations.php'))): ?>
      <div class="nav-drop <?= $isCreator ? 'active' : '' ?>">
        <button type="button" class="nav-trigger" data-drop-toggle><i class="fas fa-bullhorn"></i> Creator <i class="fas fa-chevron-down" style="font-size:10px"></i></button>
        <div class="nav-menu">
          <?php if ($foHas('campaigns.php')): ?><a href="campaigns.php" class="<?= $cur === 'campaigns.php' ? 'active' : '' ?>"><i class="fas fa-bullhorn"></i> Campagnes</a><?php endif; ?>
          <?php if ($foHas('collaborations.php')): ?><a href="collaborations.php" class="<?= $cur === 'collaborations.php' ? 'active' : '' ?>"><i class="fas fa-handshake"></i> Collaborations</a><?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($foHas('careers.php') || $foHas('skills.php') || $foHas('courses.php') || $foHas('challenges.php')): ?>
      <div class="nav-drop <?= $isLearn ? 'active' : '' ?>">
        <button type="button" class="nav-trigger" data-drop-toggle><i class="fas fa-graduation-cap"></i> Carrière &amp; Learn <i class="fas fa-chevron-down" style="font-size:10px"></i></button>
        <div class="nav-menu">
          <?php if ($foHas('careers.php')): ?><a href="careers.php" class="<?= str_starts_with($cur, 'career') ? 'active' : '' ?>"><i class="fas fa-compass"></i> Métiers</a><?php endif; ?>
          <?php if ($foHas('skills.php')): ?><a href="skills.php" class="<?= $cur === 'skills.php' ? 'active' : '' ?>"><i class="fas fa-cogs"></i> Compétences</a><?php endif; ?>
          <?php if ($foHas('courses.php')): ?><a href="courses.php" class="<?= str_starts_with($cur, 'course') ? 'active' : '' ?>"><i class="fas fa-book"></i> Cours</a><?php endif; ?>
          <?php if ($foHas('challenges.php')): ?><a href="challenges.php" class="<?= $cur === 'challenges.php' ? 'active' : '' ?>"><i class="fas fa-trophy"></i> Challenges XP</a><?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($foHas('assistant.php')): ?><a href="assistant.php" class="<?= $cur === 'assistant.php' ? 'active' : '' ?>"><i class="fas fa-robot"></i> Assistant IA</a><?php endif; ?>
      <?php if ($foHas('messages.php')): ?>
      <a href="messages.php" class="<?= $cur === 'messages.php' ? 'active' : '' ?>">
        <i class="fas fa-envelope"></i> Messages
        <?php if ($unread > 0): ?><span class="nav-badge"><?= (int)$unread ?></span><?php endif; ?>
      </a>
      <?php endif; ?>

      <div class="nav-right">
        <?php if (isRole('admin')): ?>
          <a class="pill nav-bo" href="../BackOffice/dashboard.php"><i class="fas fa-terminal"></i> Back Office</a>
        <?php endif; ?>
        <?php if ($foHas('profile.php')): ?><a href="profile.php" class="pill <?= $cur === 'profile.php' ? 'active' : '' ?>"><i class="fas fa-user-circle"></i> <?= e($auth['name']) ?></a><?php endif; ?>
        <form class="inline" method="post" action="logout.php"><?php token(); ?><button class="pill" type="submit"><i class="fas fa-sign-out-alt"></i></button></form>
      </div>
    <?php endif; ?>
  </nav>
</header>
<main>
<?php if ($flash): alert($flash['msg'], $flash['type']); endif; ?>
