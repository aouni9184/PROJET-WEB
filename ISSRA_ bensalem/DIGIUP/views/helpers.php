<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

foreach ([
    'UserController.php',
    'ServiceController.php',
    'ProjectController.php',
    'MessageController.php',
    'ChatSessionController.php',
    'ChatMessageController.php',
    'CampaignController.php',
    'CollaborationController.php',
    'CareerController.php',
    'SkillController.php',
    'LearningItemController.php',
    'LearningProgressController.php',
    'AIProvider.php',
] as $_ctrlFile) {
    $_ctrlPath = __DIR__ . '/../controllers/' . $_ctrlFile;
    if (file_exists($_ctrlPath)) require_once $_ctrlPath;
}
unset($_ctrlFile, $_ctrlPath);

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function token(): void { echo '<input type="hidden" name="csrf" value="' . e(csrf()) . '">'; }
function verify(): void
{
    if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Requête invalide (jeton CSRF expiré).');
    }
}
function go(string $url): never { header('Location: ' . $url); exit; }

function setFlash(string $msg, string $type = 'success'): void { $_SESSION['flash'] = ['msg' => $msg, 'type' => $type]; }
function pullFlash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function alert(string $msg, string $type = 'error'): void
{
    if ($msg !== '') echo '<p class="alert alert-' . e($type) . '">' . e($msg) . '</p>';
}
function errorText(Throwable $e): string
{
    return $e instanceof DomainException ? $e->getMessage() : 'Opération impossible : vérifiez les données, les doublons et les relations.';
}

function money($v): string { return number_format((float)$v, 0, ',', ' ') . ' TND'; }
function fmtDate(?string $d): string { return $d ? date('d/m/Y', strtotime($d)) : '-'; }
function excerpt(string $s, int $n = 110): string { return mb_strlen($s) > $n ? mb_substr($s, 0, $n - 1) . '…' : $s; }

function label(string $k): string
{
    static $l = [
        'admin' => 'Admin', 'freelancer' => 'Freelancer', 'client' => 'Client', 'creator' => 'Creator',
        'active' => 'Actif', 'inactive' => 'Inactif', 'banned' => 'Banni',
        'open' => 'Ouvert', 'in_progress' => 'En cours', 'completed' => 'Terminé', 'cancelled' => 'Annulé', 'closed' => 'Clôturée',
        'pending' => 'En attente', 'accepted' => 'Acceptée', 'rejected' => 'Refusée', 'unpaid' => 'Non payé', 'paid' => 'Payé',
        'low' => 'Faible', 'medium' => 'Moyenne', 'high' => 'Forte', 'very_high' => 'Très forte',
        'beginner' => 'Débutant', 'intermediate' => 'Intermédiaire', 'advanced' => 'Avancé',
        'easy' => 'Facile', 'hard' => 'Difficile', 'course' => 'Cours', 'challenge' => 'Challenge',
    ];
    return $l[$k] ?? $k;
}

function badge(string $k, string $tone = ''): string
{
    $tone = $tone ?: $k;
    return '<span class="badge b-' . e($tone) . '">' . e(label($k)) . '</span>';
}

function modules(): array
{
    return [
        'freelance' => ['name' => 'Freelance Zone', 'color' => 'var(--c-freelance)', 'page' => 'services.php',
            'tag' => 'Vendez vos services, trouvez des talents.',
            'desc' => 'Les freelancers publient leurs services, les clients publient des projets avec un budget et valident les propositions.'],
        'creator' => ['name' => 'Creator Economy', 'color' => 'var(--c-creator)', 'page' => 'campaigns.php',
            'tag' => 'Marques et créateurs, enfin connectés.',
            'desc' => 'Les marques lancent des campagnes, les créateurs proposent leur collaboration, les paiements sont suivis.'],
        'assistant' => ['name' => 'AI Career Assistant', 'color' => 'var(--c-assistant)', 'page' => 'assistant.php',
            'tag' => 'Un assistant pour votre carrière.',
            'desc' => 'Posez vos questions sur les métiers, les compétences, le freelancing et le CV. Retrouvez vos conversations.'],
        'careers' => ['name' => 'Future Jobs Explorer', 'color' => 'var(--c-careers)', 'page' => 'careers.php',
            'tag' => 'Explorez les métiers de demain.',
            'desc' => 'Descriptions, niveau de demande et compétences nécessaires pour chaque métier du numérique.'],
        'learn' => ['name' => 'Learn & Grow', 'color' => 'var(--c-learn)', 'page' => 'courses.php',
            'tag' => 'Apprenez, relevez des défis, gagnez de l’XP.',
            'desc' => 'Cours par niveau, challenges par difficulté et points XP pour mesurer votre progression.'],
    ];
}

// Authentification
function authUser(): ?array { return $_SESSION['user'] ?? null; }
function authId(): int { return (int)($_SESSION['user']['id'] ?? 0); }
function authRole(): string { return (string)($_SESSION['user']['role'] ?? ''); }
function isRole(string ...$roles): bool { return in_array(authRole(), $roles, true); }
function loginUser(array $u): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int)$u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']];
}
function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
function requireLogin(): void
{
    if (!authUser()) {
        setFlash('Connectez-vous pour accéder à cette page.', 'error');
        go('login.php');
    }
}
function requireRole(string ...$roles): void
{
    requireLogin();
    if (!isRole(...$roles)) {
        setFlash('Accès refusé pour votre rôle.', 'error');
        go('dashboard.php');
    }
}
function requireAdmin(): void
{
    if (!authUser()) {
        setFlash('Connectez-vous en tant qu’administrateur.', 'error');
        go('../FrontOffice/login.php');
    }
    if (!isRole('admin')) {
        setFlash('Accès réservé aux administrateurs.', 'error');
        go('../FrontOffice/dashboard.php');
    }
}

// Validation stricte côté serveur
function validateFields(array $d, array $rules): array
{
    $err = [];
    foreach ($rules as $f => $rs) {
        $v = trim((string)($d[$f] ?? ''));
        foreach (explode('|', $rs) as $r) {
            [$n, $a] = array_pad(explode(':', $r, 2), 2, null);
            $msg = match ($n) {
                'required'  => $v === '' ? 'Ce champ est obligatoire.' : null,
                'email'     => ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) ? 'Adresse e-mail invalide.' : null,
                'min'       => ($v !== '' && mb_strlen($v) < (int)$a) ? "Minimum $a caractères." : null,
                'max'       => (mb_strlen($v) > (int)$a) ? "Maximum $a caractères." : null,
                'numeric'   => ($v !== '' && (!is_numeric($v) || (float)$v < 0)) ? 'Valeur numérique positive requise.' : null,
                'int'       => ($v !== '' && filter_var($v, FILTER_VALIDATE_INT) === false) ? 'Nombre entier requis.' : null,
                'minval'    => ($v !== '' && is_numeric($v) && (float)$v < (float)$a) ? "La valeur minimale est $a." : null,
                'maxval'    => ($v !== '' && is_numeric($v) && (float)$v > (float)$a) ? "La valeur maximale est $a." : null,
                'gte_field' => ($v !== '' && is_numeric($v) && is_numeric($d[(string)$a] ?? '') && (float)$v < (float)$d[(string)$a]) ? 'Doit être supérieur ou égal au minimum.' : null,
                'match'     => ($v !== trim((string)($d[(string)$a] ?? ''))) ? 'Les deux champs ne correspondent pas.' : null,
                'in'        => ($v !== '' && !in_array($v, explode(',', (string)$a), true)) ? 'Valeur non valide.' : null,
                default     => null,
            };
            if ($msg) { $err[$f] = $msg; break; }
        }
    }
    return $err;
}
function err(array $errors, string $k): string
{
    return isset($errors[$k]) ? '<small class="err">' . e($errors[$k]) . '</small>' : '';
}

function field(string $name, string $label, array $data = [], string $rules = '', array $errors = [], string $type = 'text'): void
{
    $attr = $rules !== '' ? ' data-rules="' . e($rules) . '"' : '';
    echo '<label class="field">' . e($label)
        . '<input type="' . e($type) . '" name="' . e($name) . '" value="' . e($data[$name] ?? '') . '"' . $attr . '>'
        . err($errors, $name) . '</label>';
}

function textareaField(string $name, string $label, array $data = [], string $rules = '', array $errors = [], int $rows = 4): void
{
    $attr = $rules !== '' ? ' data-rules="' . e($rules) . '"' : '';
    echo '<label class="field">' . e($label)
        . '<textarea name="' . e($name) . '" rows="' . $rows . '"' . $attr . '>' . e($data[$name] ?? '') . '</textarea>'
        . err($errors, $name) . '</label>';
}

function selectField(string $name, string $label, array $opts, $value = '', string $rules = '', array $errors = [], bool $withEmpty = true): void
{
    $attr = $rules !== '' ? ' data-rules="' . e($rules) . '"' : '';
    echo '<label class="field">' . e($label) . '<select name="' . e($name) . '"' . $attr . '>';
    if ($withEmpty) echo '<option value="">-- Choisir --</option>';
    foreach ($opts as $k => $v) {
        echo '<option value="' . e($k) . '"' . ((string)$k === (string)$value ? ' selected' : '') . '>' . e($v) . '</option>';
    }
    echo '</select>' . err($errors, $name) . '</label>';
}

function postBtn(string $action, array $hidden, string $text, string $class = 'btn', string $confirm = ''): string
{
    $h = '<input type="hidden" name="csrf" value="' . e(csrf()) . '">';
    foreach ($hidden as $k => $v) $h .= '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">';
    return '<form class="inline" method="post" action="' . e($action) . '">' . $h
         . '<button type="submit" class="' . e($class) . '"' . ($confirm ? ' data-confirm="' . e($confirm) . '"' : '') . '>' . e($text) . '</button></form>';
}
