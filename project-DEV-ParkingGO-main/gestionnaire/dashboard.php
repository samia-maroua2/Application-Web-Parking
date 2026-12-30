<?php
require '../config/database.php'; require '../config/auth.php'; requireRole('gestionnaire');
$s = $pdo->prepare('SELECT * FROM companies WHERE user_id=?'); $s->execute([$_SESSION['user_id']]); $c = $s->fetch();
if (!$c) exit('Aucune entreprise liée à ce compte.');
$cid = $c['id']; $erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['lu'])) $pdo->prepare('UPDATE notifications SET lu=1 WHERE id=? AND company_id=?')->execute([(int)$_POST['lu'], $cid]);
    elseif (isset($_POST['toggle'])) $pdo->prepare('UPDATE parkings SET actif=1-actif WHERE id=? AND company_id=?')->execute([(int)$_POST['toggle'], $cid]);
    elseif (isset($_POST['gps'])) {
        $la = trim($_POST['latitude'] ?? ''); $lo = trim($_POST['longitude'] ?? '');
        if (!is_numeric($la) || !is_numeric($lo) || abs($la) > 90 || abs($lo) > 180) $erreur = 'Coordonnées GPS invalides.';
        else $pdo->prepare('UPDATE parkings SET latitude=?, longitude=? WHERE id=? AND company_id=?')->execute([$la, $lo, (int)$_POST['gps'], $cid]);
    }
    else {
        $v = array_map(fn($k) => trim($_POST[$k] ?? ''), ['nom','adresse','ville','prix','ouverture','fermeture']);
        $n = (int)($_POST['places'] ?? 0);
        if (in_array('', $v, true) || !is_numeric($v[3]) || $v[3] <= 0 || $v[5] <= $v[4] || $n < 1 || $n > 500) $erreur = 'Vérifiez les champs du parking.';
        else {
            $pdo->beginTransaction();
            $pdo->prepare('INSERT INTO parkings(company_id,nom,adresse,ville,prix,ouverture,fermeture) VALUES(?,?,?,?,?,?,?)')->execute([$cid, ...$v]);
            $pid = $pdo->lastInsertId(); $q = $pdo->prepare('INSERT INTO parking_spaces(parking_id,numero) VALUES(?,?)');
            for ($i = 1; $i <= $n; $i++) $q->execute([$pid, $i]);
            $pdo->commit();
        }
    }
    if (!$erreur) { header('Location: dashboard.php'); exit; }
}
page($c['nom']);
if ($erreur) echo '<p class="error-message">'.h($erreur).'</p>';
$s = $pdo->prepare('SELECT * FROM notifications WHERE company_id=? ORDER BY id DESC LIMIT 20'); $s->execute([$cid]); $notes = $s->fetchAll();
$s = $pdo->prepare('SELECT COUNT(*) FROM notifications WHERE company_id=? AND lu=0'); $s->execute([$cid]);
echo '<h2>Notifications ('.$s->fetchColumn().' non lues)</h2>';
table(['Message','Date',''], array_map(fn($n) => [h($n['message']), $n['date_creation'], $n['lu'] ? 'Lue' : '<form method="post">'.csrf().'<button name="lu" value="'.$n['id'].'">Marquer comme lue</button></form>'], $notes));
echo '<h2>Ajouter un parking</h2><form method="post">'.csrf().'<input name="nom" placeholder="Nom" required><input name="adresse" placeholder="Adresse" required><input name="ville" placeholder="Ville" required><input type="number" step="0.01" min="0.01" name="prix" placeholder="DH/heure" required><input type="number" name="places" min="1" max="500" placeholder="Places" required><label>Ouverture <input type="time" name="ouverture" required></label><label>Fermeture <input type="time" name="fermeture" required></label> <button>Ajouter le parking</button></form><h2>Mes parkings</h2>';
$s = $pdo->prepare('SELECT * FROM parkings WHERE company_id=?'); $s->execute([$cid]);
table(['Nom','Ville','Prix','État'], array_map(fn($p) => [h($p['nom']), h($p['ville']), $p['prix'].' DH', '<form method="post">'.csrf().'<button name="toggle" value="'.$p['id'].'">'.($p['actif'] ? 'Désactiver' : 'Activer').'</button></form>'], $s->fetchAll()));
echo '<h2>Position GPS</h2><p>Cherchez l’adresse, vérifiez le point sur OpenStreetMap, puis enregistrez.</p>';
$s = $pdo->prepare('SELECT * FROM parkings WHERE company_id=?'); $s->execute([$cid]);
foreach ($s as $p) echo '<form method="post" class="card gps" data-adresse="'.h($p['adresse'].', '.$p['ville'].', Maroc').'">'.csrf().'<b>'.h($p['nom']).'</b> <input name="latitude" placeholder="Latitude" value="'.h($p['latitude']).'" required><input name="longitude" placeholder="Longitude" value="'.h($p['longitude']).'" required><button type="button" class="geo">Chercher l’adresse</button> <button name="gps" value="'.$p['id'].'">Enregistrer</button> <a target="_blank" rel="noopener" hidden>Vérifier le point</a></form>';
echo '<h2>Réservations</h2>';
$s = $pdo->prepare('SELECT r.*, p.nom parking, u.nom, u.prenom, u.telephone, u.email FROM reservations r JOIN parkings p ON p.id=r.parking_id JOIN users u ON u.id_user=r.user_id WHERE p.company_id=? AND r.code NOT LIKE 'SIM-%' ORDER BY r.debut DESC'); $s->execute([$cid]);
table(['Numéro','Client','Contact','Parking','Arrivée','Départ','Total','Statut'], array_map(fn($r) => [h($r['code']), h($r['prenom'].' '.$r['nom']), h($r['telephone'].' / '.$r['email']), h($r['parking']), $r['debut'], $r['fin'], $r['total'].' DH', $r['statut']], $s->fetchAll()));
echo '</main></body></html>';
