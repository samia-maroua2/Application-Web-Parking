<?php
require '../config/database.php'; require '../config/auth.php'; requireRole('admin');
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['toggle'])) $pdo->prepare("UPDATE users SET actif=1-actif WHERE id_user=? AND role<>'admin'")->execute([(int)$_POST['toggle']]);
    elseif (isset($_POST['mdp'])) {
        $tmp = bin2hex(random_bytes(5));
        $pdo->prepare("UPDATE users SET password=?, reset=0 WHERE id_user=? AND role<>'admin'")->execute([password_hash($tmp, PASSWORD_DEFAULT), (int)$_POST['mdp']]);
        $_SESSION['flash'] = 'Mot de passe temporaire : '.$tmp;
    }
    else {
        [$ent,$nom,$prenom,$email,$mdp] = array_map(fn($k) => trim($_POST[$k] ?? ''), ['entreprise','nom','prenom','email','password']);
        if (!$ent || !$nom || !$prenom || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($mdp) < 8) $erreur = 'Champs invalides (mot de passe : 8 caractères minimum).';
        else try {
            $pdo->beginTransaction();
            $pdo->prepare("INSERT INTO users(nom,prenom,email,password,role) VALUES(?,?,?,?,'gestionnaire')")->execute([$nom,$prenom,$email,password_hash($mdp, PASSWORD_DEFAULT)]);
            $pdo->prepare('INSERT INTO companies(nom,user_id) VALUES(?,?)')->execute([$ent, $pdo->lastInsertId()]);
            $pdo->commit();
        } catch (PDOException $e) { $pdo->rollBack(); $erreur = 'Création impossible : cet email existe peut-être déjà.'; }
    }
    if (!$erreur) { header('Location: dashboard.php'); exit; }
}
page('Administration');
if (isset($_SESSION['flash'])) { echo '<p class="success-message">'.h($_SESSION['flash']).'</p>'; unset($_SESSION['flash']); }
echo '<a class="btn dark" href="base.php">Base de données</a>';
if ($erreur) echo '<p class="error-message">'.h($erreur).'</p>';
$stats = ['Automobilistes'=>"SELECT COUNT(*) FROM users WHERE role='automobiliste' AND id_user<>4", 'Entreprises'=>'SELECT COUNT(*) FROM companies', 'Parkings'=>'SELECT COUNT(*) FROM parkings', 'Places'=>'SELECT COUNT(*) FROM parking_spaces', 'Réservations'=>"SELECT COUNT(*) FROM reservations WHERE code NOT LIKE 'SIM-%'", 'Annulées'=>"SELECT COUNT(*) FROM reservations WHERE statut='annulee'"];
echo '<div class="cards">'; foreach ($stats as $t => $q) echo '<div class="card">'.$t.'<h2>'.$pdo->query($q)->fetchColumn().'</h2></div>'; echo '</div>';
echo '<h2>Créer une entreprise et son gestionnaire</h2><form method="post">'.csrf().'<input name="entreprise" placeholder="Entreprise" required><input name="nom" placeholder="Nom" required><input name="prenom" placeholder="Prénom" required><input type="email" name="email" placeholder="Email" required><input type="password" name="password" minlength="8" placeholder="Mot de passe" required> <button>Créer le compte</button></form><h2>Utilisateurs</h2>';
table(['Nom','Email','Rôle','Compte'], array_map(fn($u) => [h($u['prenom'].' '.$u['nom']), h($u['email']), $u['role'], $u['role']==='admin' ? 'Actif' : '<form method="post">'.csrf().'<button name="toggle" value="'.$u['id_user'].'">'.($u['actif'] ? 'Désactiver' : 'Réactiver').'</button> <button name="mdp" value="'.$u['id_user'].'">'.($u['reset'] ? '⚠ Demande : ' : '').'Nouveau mot de passe</button></form>'], $pdo->query('SELECT * FROM users WHERE id_user<>4')->fetchAll()));
echo '<h2>Réservations</h2>';
table(['Numéro','Client','Entreprise','Parking','Arrivée','Départ','Total','Statut'], array_map(fn($r) => array_map('h', $r), $pdo->query("SELECT r.code, CONCAT(u.prenom,' ',u.nom), c.nom, p.nom, r.debut, r.fin, r.total, r.statut FROM reservations r JOIN users u ON u.id_user=r.user_id JOIN parkings p ON p.id=r.parking_id JOIN companies c ON c.id=p.company_id WHERE r.code NOT LIKE 'SIM-%' ORDER BY r.debut DESC")->fetchAll()));
echo '</main></body></html>';
