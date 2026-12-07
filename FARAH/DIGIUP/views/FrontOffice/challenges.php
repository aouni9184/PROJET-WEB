<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();
$lic = new LearningItemController();
$lpc = new LearningProgressController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify();
    $cid = (int)($_POST['id'] ?? 0);
    $act = $_POST['action'] ?? '';
    $c = $lic->getById($cid, 'challenge');
    if ($c) {
        if ($act === 'complete') { $lpc->completeChallenge(authId(), $cid); setFlash('Challenge relevé ! +' . $c['xp_points'] . ' XP'); }
        elseif ($act === 'reset') { $lpc->resetChallenge(authId(), $cid); setFlash('Validation retirée.'); }
    }
    go('challenges.php');
}

$difficulty = trim((string)($_GET['difficulty'] ?? ''));
$challenges = $lic->getAllChallenges($difficulty);
$done = $lpc->getCompletedChallengeIds(authId());
$xp = $lpc->getXp(authId());
$diffOpts = array_combine(LearningItem::CHALLENGE_DIFFICULTIES, array_map('label', LearningItem::CHALLENGE_DIFFICULTIES));
$title = 'Challenges';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div><p class="eyebrow">{ Learn & Grow }</p><h1>Challenges</h1></div>
  <div class="card stat" style="--c:var(--c-learn)"><div class="stat-v"><?= (int)$xp ?> XP</div><p class="muted">Votre total</p></div>
</div>
<form class="filters panel" method="get">
  <?php selectField('difficulty', 'Difficulté', $diffOpts, $difficulty, '', [], true); ?>
  <button class="btn" type="submit">Filtrer</button>
</form>
<?php if (!$challenges): ?><p class="muted">Aucun challenge pour cette difficulté.</p><?php endif; ?>
<div class="grid">
<?php foreach ($challenges as $c): $ok = in_array((int)$c['id'], $done, true); ?>
  <article class="card">
    <p class="cat" style="color:var(--c-learn)"><?= e($c['skill_name']) ?></p>
    <h3><?= e($c['title']) ?></h3><p class="muted"><?= e($c['description']) ?></p>
    <div class="meta"><?= badge($c['difficulty']) ?><strong>+<?= (int)$c['xp_points'] ?> XP</strong></div>
    <div class="actions">
      <?= $ok
        ? postBtn('challenges.php', ['action' => 'reset', 'id' => $c['id']], 'Relevé (annuler)', 'btn')
        : postBtn('challenges.php', ['action' => 'complete', 'id' => $c['id']], 'Relever le challenge', 'btn btn-grad') ?>
    </div>
  </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
