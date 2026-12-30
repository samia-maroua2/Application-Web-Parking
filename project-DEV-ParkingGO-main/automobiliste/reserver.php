<?php
require '../config/database.php'; require '../config/auth.php'; require '../config/simulation.php'; requireRole('automobiliste');
$id = (int)($_GET['id'] ?? 0);
$p = periode($_GET['date'] ?? '', $_GET['heure'] ?? '', $_GET['depart'] ?? '');
$s = $pdo->prepare('SELECT p.* FROM parkings p JOIN companies c ON c.id=p.company_id JOIN users u ON u.id_user=c.user_id AND u.actif=1 WHERE p.id=? AND p.actif=1');
$s->execute([$id]); $k = $s->fetch();
if (!$k || !$p || $p[0]->format('H:i') < substr($k['ouverture'],0,5) || $p[1]->format('H:i') > substr($k['fermeture'],0,5)) { header('Location: ../parkings.php'); exit; }
[$x, $y] = [$p[0]->format('Y-m-d H:i'), $p[1]->format('Y-m-d H:i')];
$heures = ($p[1]->getTimestamp() - $p[0]->getTimestamp()) / 3600;
$total = round($heures * $k['prix'], 2);
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->exec('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');
        $pdo->beginTransaction();
        // Verrou sur le parking : les réservations simultanées passent une par une
        $pdo->prepare('SELECT id FROM parkings WHERE id=? FOR UPDATE')->execute([$id]);
        $s = $pdo->prepare("SELECT s.id FROM parking_spaces s WHERE s.parking_id=? AND NOT EXISTS(SELECT 1 FROM reservations r WHERE r.space_id=s.id AND r.statut='confirmee' AND r.debut<? AND r.fin>?) ORDER BY s.numero LIMIT 1");
        $s->execute([$id, $y, $x]); $place = $s->fetchColumn();
        if (!$place) { $pdo->rollBack(); $erreur = 'Plus de place libre pour cette période.'; }
        else {
            $code = 'PG-'.strtoupper(bin2hex(random_bytes(5)));
            $pdo->prepare('INSERT INTO reservations(code,user_id,parking_id,space_id,debut,fin,total) VALUES(?,?,?,?,?,?,?)')->execute([$code, $_SESSION['user_id'], $id, $place, $x, $y, $total]);
            $pdo->prepare('INSERT INTO notifications(company_id,message) VALUES(?,?)')->execute([$k['company_id'], "Nouvelle réservation $code : {$k['nom']}, $x"]);
            $pdo->commit();
            header('Location: confirmation.php?code='.$code); exit;
        }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $erreur = 'La réservation a échoué. Réessayez.';
    }
}
page('Confirmer la réservation');
if ($erreur) echo '<p class="error-message">'.h($erreur).'</p>';
fond('../'.photo($k['id']));
echo '<div class="card resume"><h2>'.ic('square-parking').h($k['nom']).'</h2><p>'.ic('user').h($_SESSION['prenom'].' '.$_SESSION['nom']).'</p><p>'.ic('log-in').$p[0]->format('d/m/Y H:i').'</p><p>'.ic('log-out').$p[1]->format('d/m/Y H:i').'</p><p>'.ic('clock').round($heures,2).' h × '.$k['prix'].' DH</p><p class="total">'.number_format($total,2).' DH</p><form method="post">'.csrf().'<button>'.ic('check-circle').' Confirmer</button></form></div></main></body></html>';
