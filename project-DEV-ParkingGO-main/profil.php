<?php
require 'config/database.php'; require 'config/auth.php'; requireLogin();
$uid = $_SESSION['user_id']; $erreur = $ok = '';
$s = $pdo->prepare('SELECT * FROM users WHERE id_user=?'); $s->execute([$uid]); $u = $s->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$nom,$prenom,$email,$tel] = array_map(fn($k) => trim($_POST[$k] ?? ''), ['nom','prenom','email','telephone']);
    $new = $_POST['nouveau'] ?? '';
    if (!password_verify($_POST['actuel'] ?? '', $u['password'])) $erreur = 'Mot de passe actuel incorrect.';
    elseif (!$nom || !$prenom || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^\+?[0-9 ]{9,18}$/', $tel)) $erreur = 'Champs invalides.';
    elseif ($new !== '' && (strlen($new) < 8 || $new !== ($_POST['confirmer'] ?? ''))) $erreur = 'Nouveau mot de passe : 8 caractères et confirmation identique.';
    else try {
        $pdo->prepare('UPDATE users SET nom=?, prenom=?, email=?, telephone=?, password=? WHERE id_user=?')->execute([$nom,$prenom,$email,$tel, $new === '' ? $u['password'] : password_hash($new, PASSWORD_DEFAULT), $uid]);
        $_SESSION['nom'] = $nom; $_SESSION['prenom'] = $prenom; $_SESSION['email'] = $email;
        $u = array_merge($u, ['nom'=>$nom,'prenom'=>$prenom,'email'=>$email,'telephone'=>$tel]); $ok = 'Profil mis à jour.';
    } catch (PDOException $e) { $erreur = 'Cet email est déjà utilisé.'; }
}
page('Profil et paramètres', '');
if ($erreur) echo '<p class="error-message">'.h($erreur).'</p>';
if ($ok) echo '<p class="success-message">'.h($ok).'</p>';
echo '<form method="post" class="card resume">'.csrf();
foreach (['prenom'=>'Prénom','nom'=>'Nom','email'=>'Email','telephone'=>'Téléphone'] as $k => $l) echo '<input name="'.$k.'" placeholder="'.$l.'" value="'.h($u[$k]).'" required>';
echo '<input type="password" name="nouveau" placeholder="Nouveau mot de passe (facultatif)"><input type="password" name="confirmer" placeholder="Confirmer"><input type="password" name="actuel" placeholder="Mot de passe actuel" required><button>Enregistrer</button><p><a href="logout.php">Déconnexion / changer de compte</a></p></form></main></body></html>';
