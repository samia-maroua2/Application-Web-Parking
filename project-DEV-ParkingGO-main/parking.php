<?php
require 'config/database.php'; require 'config/auth.php'; requireLogin(); require 'config/simulation.php';
$s = $pdo->prepare('SELECT p.*, c.nom entreprise, (SELECT COUNT(*) FROM parking_spaces WHERE parking_id=p.id) places FROM parkings p JOIN companies c ON c.id=p.company_id JOIN users u ON u.id_user=c.user_id AND u.actif=1 WHERE p.id=? AND p.actif=1');
$s->execute([(int)($_GET['id'] ?? 0)]); $k = $s->fetch();
if (!$k) { header('Location: map.php'); exit; }
page($k['nom'], '');
fond(photo($k['id']));
echo '<div class="card"><img class="photo big" src="'.photo($k['id']).'" alt=""><p>'.h($k['adresse'].', '.$k['ville']).'</p><p>Géré par '.h($k['entreprise']).'</p><p>'.substr($k['ouverture'],0,5).' à '.substr($k['fermeture'],0,5).', '.$k['places'].' places au total</p><p><b>'.$k['prix'].' DH/h</b></p><a class="btn" href="reservation.php?ville='.urlencode($k['ville']).'">Réserver</a> ';
if ($k['latitude'] !== null) echo '<a class="btn dark" href="map.php?focus='.$k['id'].'">Voir sur la carte</a>';
echo '</div></main></body></html>';
