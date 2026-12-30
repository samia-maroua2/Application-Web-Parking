<?php
require 'config/database.php'; require 'config/auth.php'; checkCsrf();
$envoye = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($envoye) $pdo->prepare("UPDATE users SET reset=1 WHERE email=? AND role<>'admin'")->execute([trim($_POST['email'] ?? '')]);
page('Mot de passe oublié', '');
if ($envoye) echo '<p class="success-message">Demande enregistrée. L’administrateur vous communiquera un mot de passe temporaire.</p><a class="btn" href="login.php">Connexion</a>';
else echo '<form method="post" class="card resume">'.csrf().'<input type="email" name="email" placeholder="Votre email" required> <button>Envoyer la demande</button></form>';
echo '</main></body></html>';
