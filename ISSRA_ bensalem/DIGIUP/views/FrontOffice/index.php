<?php
require_once __DIR__ . '/../helpers.php';
$mods = modules();
$statsUsers = class_exists('UserController') ? (new UserController())->countUsers() : 0;
$statsServices = class_exists('ServiceController') ? (new ServiceController())->countServices() : 0;
$statsCourses = class_exists('LearningItemController') ? count((new LearningItemController())->getAllCourses()) + count((new LearningItemController())->getAllChallenges()) : 0;
$icons = [
    'freelance' => 'fa-briefcase',
    'creator'   => 'fa-bullhorn',
    'assistant' => 'fa-robot',
    'careers'   => 'fa-compass',
    'learn'     => 'fa-graduation-cap',
];
$previewMeta = [
    'freelance' => ['Freelance', 'Services & missions clients', 'Missions'],
    'creator'   => ['Création de contenu', 'Campagnes marques & créateurs', 'Campagnes'],
    'assistant' => ['Assistant carrière IA', 'Conseils CV & orientation 24/7', 'IA Chat'],
    'careers'   => ['Métiers d’avenir', 'Fiches métiers & compétences clés', 'Carrières'],
    'learn'     => ['Challenges XP', 'Cours pratiques & défis notés', 'XP & Cours'],
];
$title = 'Accueil';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-grid">
    <div>
      <span class="eyebrow">Plateforme Économie Numérique</span>
      <h1>Your gateway to the digital economy</h1>
      <p class="lead">Freelance, création de contenu, assistant carrière IA, métiers d'avenir et challenges XP : développez votre activité et vos compétences dans un seul écosystème.</p>
      <div class="actions">
        <a class="btn btn-grad" href="<?= authUser() ? 'dashboard.php' : 'register.php' ?>"><i class="fas fa-arrow-right"></i> <?= authUser() ? 'Accéder au Dashboard' : 'Commencer gratuitement' ?></a>
        <?php if (!authUser()): ?><a class="btn btn-light" href="login.php"><i class="fas fa-sign-in-alt"></i> Se connecter</a><?php endif; ?>
      </div>
      <div class="hero-stats">
        <div class="hero-stat"><strong><?= (int)$statsUsers ?>+</strong><span>Talents &amp; Marques</span></div>
        <div class="hero-stat"><strong><?= (int)$statsServices ?>+</strong><span>Services Freelance</span></div>
        <div class="hero-stat"><strong><?= (int)$statsCourses ?></strong><span>Cours &amp; Challenges</span></div>
      </div>
    </div>

    <div class="hero-preview" aria-label="Aperçu des 5 espaces DIGIUP">
      <div class="preview-head">
        <span class="preview-dots"><i></i><i></i><i></i></span>
        <span class="preview-status"><i class="fas fa-bolt"></i> Écosystème DIGIUP · 5 Pôles</span>
      </div>
      <img class="preview-visual" src="../assets/img/digiup-hero-visual.svg" alt="Écosystème DIGIUP : Freelance, Créateurs, IA Carrière, Métiers et Défis XP">
      <?php foreach ($mods as $k => $m): [$shortTitle, $shortSub, $tag] = $previewMeta[$k] ?? [$m['name'], $m['tag'], 'Module']; ?>
        <div class="preview-item">
          <div class="preview-ico" style="background:<?= e($m['color']) ?>"><i class="fas <?= e($icons[$k] ?? 'fa-star') ?>"></i></div>
          <div>
            <b><?= e($shortTitle) ?></b>
            <small><?= e($shortSub) ?></small>
          </div>
          <span class="preview-tag"><?= e($tag) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="section-head" id="modules">
  <div>
    <p class="eyebrow">{ 5 Pôles Intégrés }</p>
    <h2>Une plateforme, cinq espaces spécialisés</h2>
  </div>
  <p class="muted">Chaque rôle dispose d'outils dédiés pour publier, collaborer, apprendre et suivre ses résultats.</p>
</div>

<div class="grid">
  <?php foreach ($mods as $k => $m):
    $dest = !authUser() ? 'login.php' : (file_exists(__DIR__ . '/' . $m['page']) ? $m['page'] : 'dashboard.php');
  ?>
    <article class="card mod-card" style="--c:<?= e($m['color']) ?>">
      <div class="ico-box" style="--c:<?= e($m['color']) ?>;background:color-mix(in srgb, <?= e($m['color']) ?> 12%, transparent)"><i class="fas <?= e($icons[$k] ?? 'fa-layer-group') ?>"></i></div>
      <p class="cat" style="color:<?= e($m['color']) ?>"><?= e($m['name']) ?></p>
      <h3><?= e($m['tag']) ?></h3>
      <p class="muted"><?= e($m['desc']) ?></p>
      <div class="actions">
        <a class="btn" href="<?= e($dest) ?>">Explorer <i class="fas fa-chevron-right" style="font-size:11px"></i></a>
      </div>
    </article>
  <?php endforeach; ?>
</div>

<div class="section-head" id="avantages">
  <div>
    <p class="eyebrow">{ Pourquoi DIGIUP }</p>
    <h2>Conçu pour passer à l'action</h2>
  </div>
</div>

<div class="grid g4">
  <div class="card">
    <div class="ico-box"><i class="fas fa-layer-group"></i></div>
    <h3>Écosystème unifié</h3>
    <p class="muted">Missions freelance, campagnes créateurs, orientation et apprentissage réunis sans friction.</p>
  </div>
  <div class="card">
    <div class="ico-box" style="--c:var(--c-freelance);background:color-mix(in srgb, var(--c-freelance) 12%, transparent)"><i class="fas fa-user-shield"></i></div>
    <h3>Parcours par rôle</h3>
    <p class="muted">Freelancer, Client, Creator ou Admin : chacun accède exactement aux actions adaptées à son profil.</p>
  </div>
  <div class="card">
    <div class="ico-box" style="--c:var(--c-learn);background:color-mix(in srgb, var(--c-learn) 12%, transparent)"><i class="fas fa-trophy"></i></div>
    <h3>Pratique &amp; Points XP</h3>
    <p class="muted">Cours ciblés et challenges concrets avec cumul de points XP pour prouver vos compétences.</p>
  </div>
  <div class="card">
    <div class="ico-box" style="--c:var(--c-assistant);background:color-mix(in srgb, var(--c-assistant) 12%, transparent)"><i class="fas fa-comments"></i></div>
    <h3>Messagerie &amp; IA</h3>
    <p class="muted">Échangez directement sur les projets et consultez l'assistant carrière à tout moment.</p>
  </div>
</div>

<section class="cta-band">
  <div>
    <p class="eyebrow">{ Prêt à démarrer ? }</p>
    <h2 style="margin:0">Rejoignez la communauté DIGIUP dès aujourd'hui</h2>
    <p class="muted" style="margin:6px 0 0">Créez votre compte en quelques secondes ou testez avec un compte de démonstration.</p>
  </div>
  <div class="actions" style="margin:0">
    <a class="btn btn-grad" href="<?= authUser() ? 'dashboard.php' : 'register.php' ?>"><i class="fas fa-rocket"></i> <?= authUser() ? 'Mon Dashboard' : 'Créer un compte' ?></a>
    <?php if (!authUser()): ?><a class="btn" href="login.php"><i class="fas fa-sign-in-alt"></i> Se connecter</a><?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
