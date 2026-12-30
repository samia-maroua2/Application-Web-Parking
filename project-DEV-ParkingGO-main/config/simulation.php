<?php
// Mode démo : remplit au hasard des places à chaque recherche. Mettre false pour la désactiver.
const SIMULATION = true;
function simuler(PDO $pdo, int $parking, string $debut, string $fin) {
    if (!SIMULATION) return;
    $pdo->beginTransaction();
    $pdo->prepare('SELECT id FROM parkings WHERE id=? FOR UPDATE')->execute([$parking]);
    $pdo->prepare("DELETE FROM reservations WHERE parking_id=? AND code LIKE 'SIM-%'")->execute([$parking]);
    $s = $pdo->prepare("SELECT s.id FROM parking_spaces s WHERE s.parking_id=? AND NOT EXISTS(SELECT 1 FROM reservations r WHERE r.space_id=s.id AND r.statut='confirmee' AND r.debut<? AND r.fin>?)");
    $s->execute([$parking, $fin, $debut]);
    $libres = $s->fetchAll(PDO::FETCH_COLUMN);
    shuffle($libres);
    $q = $pdo->prepare("INSERT INTO reservations(code,user_id,parking_id,space_id,debut,fin,total) VALUES(?,4,?,?,?,?,0)");
    // Au moins une place reste libre
    foreach (array_slice($libres, 0, random_int(0, max(0, count($libres) - 1))) as $place)
        $q->execute(['SIM-'.bin2hex(random_bytes(6)), $parking, $place, $debut, $fin]);
    $pdo->commit();
}
function photo(int $id): string {
    $p = ['parking-centre-couvert','parking-vert','parking-les-arbres','parking-intelligent','parking-jardin-aerien'];
    return 'images/'.$p[($id - 1) % count($p)].'.png';
}
