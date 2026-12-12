<?php
// An isolated election per browser. The public host never connects to the original voter database.
session_start();
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function go($page) {
    header('Location: ' . $page, true, 303);
    exit;
}
function csrf() {
    echo '<input type="hidden" name="csrf" value="' . escape($_SESSION['csrf']) . '">';
}
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    $_SESSION['candidates'] = [
        1 => ['Anita Rai', 'Representative', 26],
        2 => ['Nabin Shah', 'Representative', 23],
        3 => ['Mira Thapa', 'Representative', 18],
    ];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Session expired. <a href="/">Return home</a>');
    }
    $id = (int)($_POST['id'] ?? 0);
    switch ($_POST['action'] ?? '') {
        case 'add':
            $name = trim((string)($_POST['candidate_name'] ?? ''));
            $position = trim((string)($_POST['position'] ?? ''));
            if ($name && $position && strlen($name) <= 120 && strlen($position) <= 80 && count($_SESSION['candidates']) < 25) {
                $_SESSION['candidates'][] = [$name, $position, 0];
            }
            go('admin_dashboard.php');
        case 'remove':
            if ($id !== ($_SESSION['vote'] ?? null)) unset($_SESSION['candidates'][$id]);
            go('admin_dashboard.php');
        case 'vote':
            if (!isset($_SESSION['vote']) && isset($_SESSION['candidates'][$id])) {
                $_SESSION['vote'] = $id;
                $_SESSION['candidates'][$id][2]++;
            }
            go('result.php');
        case 'reset':
            $_SESSION = [];
            session_destroy();
            go('/');
    }
}
function rows($mode) {
    $number = 0;
    foreach ($_SESSION['candidates'] as $id => [$name, $position, $count]) {
        echo '<tr><td>' . ++$number . '</td><td>' . escape($name) . '</td><td>' . escape($position) . '</td><td>';
        if ($mode === 'results') {
            echo $count;
        } elseif ($mode === 'vote' && isset($_SESSION['vote'])) {
            echo $_SESSION['vote'] === $id ? 'Your vote' : '—';
        } elseif ($mode === 'remove' && ($_SESSION['vote'] ?? null) === $id) {
            echo 'Voted';
        } else {
            echo '<form method="post">';
            csrf();
            echo '<input type="hidden" name="id" value="' . $id . '"><button name="action" value="' . $mode . '">' . ucfirst($mode) . '</button></form>';
        }
        echo '</td></tr>';
    }
    if (!$number) echo '<tr><td colspan="4">Add a candidate in the admin dashboard.</td></tr>';
}
function navigation() { ?>
<nav><a href="/">eMATADAN</a><a href="voter.php">Vote</a><a href="admin_dashboard.php">Manage</a><a href="result.php">Results</a>
<form method="post"><?php csrf(); ?><button name="action" value="reset">Reset</button></form></nav>
<p class="notice">Practice election · Fictional data · Only your browser session sees these changes.</p>
<?php }
