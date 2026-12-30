<?php
require 'config/database.php'; require 'config/auth.php'; requireLogin(); require 'config/simulation.php';
$ville = trim($_GET['ville'] ?? ''); $date = $_GET['date'] ?? ''; $a = $_GET['heure'] ?? ''; $d = $_GET['depart'] ?? '';
page($titre ?? 'Rechercher un parking', '');
if (isset($etapes)) echo '<div class="cards"><div class="card etape"><i data-lucide="search"></i>Chercher</div><div class="card etape"><i data-lucide="square-parking"></i>Choisir</div><div class="card etape"><i data-lucide="ticket"></i>Ticket</div></div>';
echo '<form class="recherche"><label>'.ic('map-pin').'<input name="ville" placeholder="Ville" value="'.h($ville).'" required></label><label>'.ic('calendar').'<input type="date" name="date" id="date" value="'.h($date).'" required></label><label>'.ic('log-in').'<input type="time" name="heure" value="'.h($a).'" required></label><label>'.ic('log-out').'<input type="time" name="depart" value="'.h($d).'" required></label><button>'.ic('search').' Rechercher</button></form>';
if ($ville !== '' && $date !== '') {
    $p = periode($date, $a, $d);
    if (!$p) { echo '<p class="error-message">Choisissez une période future, avec un départ après l’arrivée.</p>'; }
    else {
        $s = $pdo->prepare('SELECT id FROM parkings WHERE actif=1 AND ville LIKE ?'); $s->execute(["%$ville%"]);
        foreach ($s->fetchAll(PDO::FETCH_COLUMN) as $pid) simuler($pdo, $pid, $p[0]->format('Y-m-d H:i'), $p[1]->format('Y-m-d H:i'));
        $s = $pdo->prepare("SELECT p.*, c.nom entreprise, COUNT(s.id) libres FROM parkings p
          JOIN companies c ON c.id=p.company_id JOIN users u ON u.id_user=c.user_id AND u.actif=1
          JOIN parking_spaces s ON s.parking_id=p.id
          WHERE p.actif=1 AND p.ville LIKE ? AND p.ouverture<=? AND p.fermeture>=?
          AND NOT EXISTS(SELECT 1 FROM reservations r WHERE r.space_id=s.id AND r.statut='confirmee' AND r.debut<? AND r.fin>?)
          GROUP BY p.id");
        $s->execute(["%$ville%", $a, $d, $p[1]->format('Y-m-d H:i'), $p[0]->format('Y-m-d H:i')]);
        $rows = $s->fetchAll();
        if (!$rows) echo '<p>Aucun parking disponible. Essayez une autre heure ou une autre ville.</p>';
        echo '<div class="cards">';
        foreach ($rows as $r) echo '<div class="card parking"><div class="cover" style="background-image:url('.photo($r['id']).')"><span class="badge">'.$r['prix'].' DH/h</span></div><h2>'.h($r['nom']).'</h2><p>'.ic('map-pin').h($r['adresse'].', '.$r['ville']).'</p><p>'.ic('clock').substr($r['ouverture'],0,5).' - '.substr($r['fermeture'],0,5).'</p><p class="libre">'.ic('car').$r['libres'].' places</p><a class="btn" href="automobiliste/reserver.php?'.h(http_build_query(['id'=>$r['id'],'date'=>$date,'heure'=>$a,'depart'=>$d])).'">'.ic('calendar-check').' Réserver</a> <a class="btn dark" href="parking.php?id='.$r['id'].'">'.ic('info').' Détails</a></div>';
        echo '</div>';
    }
}
echo '</main></body></html>';
