<?php
require '../config/database.php'; require '../config/auth.php'; requireRole('admin');
page('Base de données');
$tables = ['users','companies','parkings','parking_spaces','reservations','notifications'];
$t = in_array($_GET['t'] ?? '', $tables, true) ? $_GET['t'] : 'users';
foreach ($tables as $n) echo '<a class="btn" href="?t='.$n.'">'.$n.'</a> ';
$rows = $pdo->query("SELECT * FROM $t LIMIT 500")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as &$r) { unset($r['password']); $r = array_map('h', $r); }
unset($r);
if ($rows) table(array_keys($rows[0]), $rows);
echo '</main></body></html>';
