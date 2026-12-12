<?php
declare(strict_types=1);

// Each visitor gets one private, disposable practice election.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('practice_vote');
session_set_cookie_params([
    'lifetime' => 0, 'path' => '/', 'httponly' => true,
    'secure' => PHP_SAPI !== 'cli-server', 'samesite' => 'Lax'
]);
session_start();
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; script-src 'none'; object-src 'none'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
header('Referrer-Policy: no-referrer');
header('Permissions-Policy: microphone=(), camera=(), geolocation=()');
header('Cache-Control: private, no-store');
header_remove('X-Powered-By');

function escape(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function go(string $page, string $message = ''): never {
    if ($message !== '') $_SESSION['message'] = $message;
    header('Location: ' . $page, true, 303);
    exit;
}
function field(string $name): string {
    return is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : '';
}
function csrf(): void {
    echo '<input type="hidden" name="csrf" value="' . escape($_SESSION['csrf']) . '">';
}
function election(): void {
    session_regenerate_id(true);
    $_SESSION = [
        'csrf' => bin2hex(random_bytes(32)), 'started' => time(),
        'candidates' => [
            1 => ['Anita Rai', 26],
            2 => ['Nabin Shah', 23],
            3 => ['Mira Thapa', 18]
        ]
    ];
}

if (time() - ($_SESSION['started'] ?? 0) >= 3600) election();
$page = basename($_SERVER['SCRIPT_NAME']);
if (!in_array($page, ['index.php','voter.php','result.php','admin_dashboard.php','addcandidate.php'], true)) {
    http_response_code(404);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], field('csrf'))) {
        http_response_code(403);
        exit('Your session expired. <a href="/">Restart the practice election</a>');
    }
    $action = field('action');
    if ($action === 'reset') {
        election();
        go('/', 'A fresh practice election is ready.');
    }
    $routes = ['add'=>'addcandidate.php','vote'=>'voter.php','remove'=>'admin_dashboard.php'];
    if (($routes[$action] ?? null) !== $page) {
        http_response_code(400);
        exit('Invalid action.');
    }
    if ($action === 'add') {
        $name = field('candidate_name');
        if (strlen($name) > 120 || !preg_match("/^[\\p{L}][\\p{L}\\p{M} .’'-]{1,39}$/uD", $name)) {
            go($page, 'Enter a fictional name with 2 to 40 characters.');
        }
        foreach ($_SESSION['candidates'] as [$existing]) {
            if (strcasecmp($existing, $name) === 0) go($page, 'This candidate is already on the ballot.');
        }
        if (count($_SESSION['candidates']) >= 25) go($page, 'The ballot is full. Remove a candidate first.');
        $_SESSION['candidates'][] = [$name, 0];
        go('admin_dashboard.php', 'Candidate added.');
    }
    $id = filter_var(field('id'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if (!$id || !isset($_SESSION['candidates'][$id])) go($page, 'Choose an existing candidate.');
    if ($action === 'vote') {
        if (isset($_SESSION['vote'])) go('result.php', 'You already voted in this election.');
        $_SESSION['vote'] = $id;
        $_SESSION['candidates'][$id][1]++;
        go('result.php', 'Your practice vote was counted.');
    }
    if ($id === ($_SESSION['vote'] ?? null)) go($page, 'The candidate you voted for must stay on the ballot.');
    if (count($_SESSION['candidates']) < 3) go($page, 'Keep at least two candidates on the ballot.');
    unset($_SESSION['candidates'][$id]);
    go($page, 'Candidate removed.');
} elseif (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit;
}

function startPage(string $title): void {
    global $page;
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($title) ?> · eMATADAN</title>
    <link rel="stylesheet" href="/hosted.css?v=<?= filemtime(__DIR__ . '/hosted.css') ?>">
    <link rel="icon" href="/vote.svg" type="image/svg+xml">
</head>
<body>
<header><nav>
    <a class="logo" href="/"><span>✓</span>eMATADAN</a>
    <?php foreach (['voter.php'=>'Vote','result.php'=>'Results','admin_dashboard.php'=>'Manage'] as $url=>$label): ?>
    <a href="/<?= $url ?>" <?= $page === $url ? 'aria-current="page"' : '' ?>><?= $label ?></a>
    <?php endforeach; ?>
    <form method="post"><?php csrf(); ?><button name="action" value="reset">Reset</button></form>
</nav></header>
<main>
<?php if (isset($_SESSION['message'])): ?>
    <div class="message" role="status"><?= escape($_SESSION['message']) ?></div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>
<?php }
function finishPage(): void { ?>
</main>
<footer>Practice election · Your changes are private to this browser session and expire after one hour.</footer>
</body></html>
<?php }
