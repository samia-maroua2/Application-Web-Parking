<?php
require 'config/database.php'; require 'config/auth.php'; requireRole('gestionnaire');
$s = $pdo->prepare('SELECT COUNT(*) FROM notifications n JOIN companies c ON c.id=n.company_id WHERE c.user_id=? AND n.lu=0');
$s->execute([$_SESSION['user_id']]);
header('Content-Type: application/json');
echo json_encode(['non_lues' => (int)$s->fetchColumn()]);
