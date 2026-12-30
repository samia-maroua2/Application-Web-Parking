<?php
require 'config/database.php'; require 'config/auth.php'; requireLogin();
$s = $pdo->prepare("SELECT p.id, p.nom, p.adresse, p.ville, p.prix, p.latitude lat, p.longitude lng,
 (SELECT COUNT(*) FROM parking_spaces s WHERE s.parking_id=p.id AND NOT EXISTS(SELECT 1 FROM reservations r WHERE r.space_id=s.id AND r.statut='confirmee' AND r.debut<? AND r.fin>?)) libres
 FROM parkings p JOIN companies c ON c.id=p.company_id JOIN users u ON u.id_user=c.user_id AND u.actif=1
 WHERE p.actif=1 AND p.latitude IS NOT NULL AND p.longitude IS NOT NULL");
$s->execute([date('Y-m-d H:i', time()+3600), date('Y-m-d H:i')]);
$liste = $s->fetchAll();
page('Parkings sur la carte', '');
echo '<div class="filtres"><input id="f-ville" placeholder="Ville"><input id="f-prix" type="number" min="0" placeholder="Prix max (DH/h)"><label><input id="f-dispo" type="checkbox"> Disponibles (heure à venir)</label><button id="moi" type="button">Ma position</button></div>';
if (!$liste) echo '<p class="error-message">Aucun parking géolocalisé. Le gestionnaire doit renseigner les coordonnées GPS.</p>';
leaflet();
echo '<div id="map" data-focus="'.(int)($_GET['focus'] ?? 0).'" data-parkings="'.h(json_encode($liste)).'"></div></main></body></html>';
