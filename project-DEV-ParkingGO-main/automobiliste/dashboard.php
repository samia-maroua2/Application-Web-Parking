<?php
require '../config/database.php'; require '../config/auth.php'; requireRole('automobiliste');
$uid = $_SESSION['user_id'];
if (isset($_POST['annuler'])) {
    $pdo->beginTransaction();
    $s = $pdo->prepare("SELECT r.code, p.company_id FROM reservations r JOIN parkings p ON p.id=r.parking_id WHERE r.id=? AND r.user_id=? AND r.statut='confirmee' AND r.debut>? FOR UPDATE");
    $s->execute([(int)$_POST['annuler'], $uid, date('Y-m-d H:i')]);
    if ($r = $s->fetch()) {
        $pdo->prepare("UPDATE reservations SET statut='annulee' WHERE id=?")->execute([(int)$_POST['annuler']]);
        $pdo->prepare('INSERT INTO notifications(company_id,message) VALUES(?,?)')->execute([$r['company_id'], 'Réservation annulée : '.$r['code']]);
    }
    $pdo->commit(); header('Location: dashboard.php'); exit;
}
page('Mes réservations');
if (isset($_GET['ok'])) echo '<p class="success-message">Réservation confirmée : '.h($_GET['ok']).'</p>';
echo '<a class="btn" href="../parkings.php">Rechercher un parking</a>';
$s = $pdo->prepare('SELECT r.*, p.nom, s.numero FROM reservations r JOIN parkings p ON p.id=r.parking_id JOIN parking_spaces s ON s.id=r.space_id WHERE r.user_id=? ORDER BY r.debut DESC');
$s->execute([$uid]); $now = date('Y-m-d H:i:s'); $rows = [];
foreach ($s as $r) {
    $etat = $r['statut']==='annulee' ? 'Annulée' : ($r['fin']<$now ? 'Terminée' : ($r['debut']>$now ? 'À venir' : 'En cours'));
    $rows[] = [h($r['code']), h($r['nom']), $r['numero'], $r['debut'], $r['fin'], $r['total'].' DH', $etat, $etat==='À venir' ? '<form method="post">'.csrf().'<button name="annuler" value="'.$r['id'].'">Annuler</button></form>' : '', '<a href="confirmation.php?code='.urlencode($r['code']).'">Localisation</a>'];
}
table(['Numéro','Parking','Place','Arrivée','Départ','Total','Statut','',''], $rows);
echo '</main></body></html>';
