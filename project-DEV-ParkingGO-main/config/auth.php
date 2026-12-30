<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
date_default_timezone_set('Africa/Casablanca');
function isLoggedIn() { return isset($_SESSION['user_id']); }
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function csrf() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';
}
function checkCsrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403); exit('Requête invalide.');
    }
}
function requireRole($role) {
    global $pdo;
    if (!isLoggedIn()) { header('Location: ../login.php'); exit; }
    $s = $pdo->prepare('SELECT 1 FROM users WHERE id_user=? AND role=? AND actif=1');
    $s->execute([$_SESSION['user_id'], $role]);
    if (!$s->fetch()) { header('Location: ../logout.php'); exit; }
    checkCsrf();
}
function requireLogin($base = '') {
    global $pdo;
    if (!isLoggedIn()) { header('Location: '.$base.'login.php'); exit; }
    $s = $pdo->prepare('SELECT 1 FROM users WHERE id_user=? AND actif=1'); $s->execute([$_SESSION['user_id']]);
    if (!$s->fetch()) { header('Location: '.$base.'logout.php'); exit; }
    checkCsrf();
}
function redirectByRole() {
    $r = $_SESSION['role'];
    if (in_array($r, ['automobiliste','gestionnaire','admin'], true)) header("Location: $r/dashboard.php");
    exit;
}
// Renvoie [début, fin] ou null si la période est invalide
function periode($date, $a, $d) {
    $x = DateTime::createFromFormat('!Y-m-d H:i', "$date $a");
    $y = DateTime::createFromFormat('!Y-m-d H:i', "$date $d");
    return ($x && $y && $x > new DateTime() && $y > $x) ? [$x, $y] : null;
}
function page($titre, $base = '../') {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($titre).' - ParkiGo</title><link rel="stylesheet" href="'.$base.'style.css"><script src="https://cdn.jsdelivr.net/npm/lucide@0.383.0/dist/umd/lucide.min.js" defer></script><script src="'.$base.'script.js" defer></script></head><body><header class="navbar"><a href="'.$base.'index.php" class="logo"><img src="'.$base.'images/logo.png" alt="Parking GO"></a><nav><a href="'.$base.'index.php">Accueil</a><a href="'.$base.'parkings.php">Rechercher</a><a href="'.$base.'reservation.php">Réserver</a><a href="'.$base.'map.php">Carte</a></nav><div class="nav-buttons">';
    if (isLoggedIn() && $_SESSION['role'] === 'gestionnaire') echo '<a class="cloche" data-api="'.$base.'notifications.php" href="'.$base.'gestionnaire/dashboard.php"><i data-lucide="bell"></i><b></b></a>';
    if (isLoggedIn()) echo '<a class="login-btn" href="'.$base.'profil.php"><i data-lucide="settings"></i> Profil</a>';
    echo isLoggedIn() ? '<a class="login-btn" href="'.$base.h($_SESSION['role']).'/dashboard.php">Mon espace</a><a class="register-btn" href="'.$base.'logout.php">Déconnexion</a>' : '<a class="login-btn" href="'.$base.'login.php">Connexion</a>';
    echo '</div></header><main class="app"><h1>'.h($titre).'</h1>';
}
function ic($n) { return '<i data-lucide="'.$n.'"></i>'; }
function fond($url) { echo '<style>body{background:linear-gradient(#0b1533b3,#0b1533b3),url('.$url.') center/cover fixed}.app h1{color:#fff}</style>'; }
function leaflet() {
    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css"><script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>';
}
function table($head, $rows) {
    echo '<div class="scroll"><table><tr>'; foreach ($head as $c) echo "<th>$c</th>"; echo '</tr>';
    foreach ($rows as $r) { echo '<tr>'; foreach ($r as $c) echo "<td>$c</td>"; echo '</tr>'; }
    echo '</table></div>';
}
