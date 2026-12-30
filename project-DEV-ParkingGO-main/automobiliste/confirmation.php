<?php
require '../config/database.php'; require '../config/auth.php'; require '../config/simulation.php'; requireRole('automobiliste');
$s = $pdo->prepare('SELECT r.*, p.nom, p.adresse, p.ville, p.latitude, p.longitude, u.telephone contact FROM reservations r JOIN parkings p ON p.id=r.parking_id JOIN companies c ON c.id=p.company_id JOIN users u ON u.id_user=c.user_id WHERE r.code=? AND r.user_id=?');
$s->execute([$_GET['code'] ?? '', $_SESSION['user_id']]); $r = $s->fetch();
if (!$r) { header('Location: dashboard.php'); exit; }
page($r['statut'] === 'annulee' ? 'Réservation annulée' : 'Votre réservation');
fond('../'.photo($r['parking_id']));
if ($r['statut'] !== 'annulee') {
    $t = ['code'=>$r['code'], 'parking'=>$r['nom'], 'adresse'=>$r['adresse'].', '.$r['ville'], 'client'=>$_SESSION['prenom'].' '.$_SESSION['nom'], 'arrivee'=>date('d/m/Y H:i', strtotime($r['debut'])), 'depart'=>date('d/m/Y H:i', strtotime($r['fin'])), 'total'=>$r['total'].' DH', 'contact'=>$r['contact']];
    echo '<div class="card resume"><canvas id="ticket" width="900" height="520" data-ticket="'.h(json_encode($t)).'"></canvas><button id="t-img" type="button">'.ic('image').' Image</button> <button id="t-pdf" type="button">'.ic('file-text').' PDF</button></div><script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>';
}
echo '<div class="card"><h2>'.h($r['nom']).'</h2><p>'.h($r['adresse'].', '.$r['ville']).'</p><p>Numéro : <b>'.h($r['code']).'</b></p><p>Arrivée : '.date('d/m/Y à H:i', strtotime($r['debut'])).'</p><p>Départ : '.date('d/m/Y à H:i', strtotime($r['fin'])).'</p><p>Total : <b>'.$r['total'].' DH</b></p>';
if ($r['latitude'] !== null) {
    echo '<a class="btn" href="../map.php?focus='.$r['parking_id'].'">Voir sur la carte</a> <a class="btn dark" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&destination='.$r['latitude'].','.$r['longitude'].'">Obtenir l’itinéraire</a></div>';
    leaflet();
    echo '<div id="map" data-focus="'.$r['parking_id'].'" data-parkings="'.h(json_encode([['id'=>$r['parking_id'],'nom'=>$r['nom'],'adresse'=>$r['adresse'],'ville'=>$r['ville'],'lat'=>$r['latitude'],'lng'=>$r['longitude']]])).'"></div>';
} else echo '<p>La position GPS de ce parking n’est pas encore renseignée.</p></div>';
echo '</main></body></html>';
