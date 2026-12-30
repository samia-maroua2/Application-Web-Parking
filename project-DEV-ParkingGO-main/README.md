# ParkiGo : installation (XAMPP)
1. Copier le dossier dans `xampp/htdocs/parkigo`, démarrer Apache et MySQL (PHP 8 requis).
2. phpMyAdmin > Importer `database.sql` (attention : il supprime et recrée les tables).
3. `config/database.php` utilise le port 3307 ; mettre 3306 si c'est le port de votre MySQL.
4. Ouvrir http://localhost/parkigo/

## Comptes de démonstration (mot de passe : Demo@2026)
Admin : admin@parkigo.ma | Client : client@parkigo.ma
Responsables : gestion@ (Centre), vert@, arbres@, intelligent@, jardin@parkigo.ma
Les positions GPS de démonstration sont fictives (aléatoires).

## Tests
1. Inscrire un client, puis se connecter avec les 3 comptes.
2. Admin : créer une entreprise. Ce gestionnaire ajoute un parking.
3. Client : chercher « Settat » à une date future entre 07:00 et 23:00, puis réserver.
4. Gestionnaire : voir la notification. Admin : voir la réservation.
5. Réserver 3 fois la même période au Parking Centre (3 places) : il disparaît de la recherche.
6. Client : annuler ; la place redevient libre.

## Version 4
Réimporter `database.sql` (efface les données). 20 parkings ; noms, téléphones et positions fictifs.
Responsables : rabat1, rabat2, casablanca1, mohammedia1, mohammedia2, tanger1, tanger2, agadir1, agadir2, benimellal1, laayoune1, tetouan1, marrakech1, fes1, oujda1 (@parkigo.ma), mot de passe Demo@2026.
Mot de passe oublié : l'admin clique « Nouveau mot de passe ».
phpMyAdmin : définir un mot de passe root MySQL (puis le reporter dans config/database.php).
