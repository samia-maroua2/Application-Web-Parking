<?php require_once 'config/auth.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ParkiGo | Réservation de parking</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">

    <a href="index.php" class="logo">
        <img src="images/logo.png" alt="Parking GO">
    </a>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="#services">Services</a>
        <a href="#about">À propos</a>
        <a href="#contact">Contact</a>
        <a href="map.php">Carte</a>
    </nav>

    <div class="nav-buttons">
<?php if (isLoggedIn()): ?>
        <a href="<?= h($_SESSION['role']) ?>/dashboard.php" class="login-btn">Mon espace</a>
        <a href="profil.php" class="login-btn">Profil</a>
        <a href="logout.php" class="register-btn">Déconnexion</a>
<?php else: ?>
        <a href="login.php" class="login-btn">Connexion</a>
        <a href="register.php" class="register-btn">S'inscrire</a>
<?php endif; ?>
    </div>

</header>


<!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <span class="subtitle">STATIONNEMENT INTELLIGENT</span>

        <h1>
            Trouvez votre place de parking
            <span>en quelques secondes.</span>
        </h1>

        <p>
            Recherchez, comparez et réservez votre place
            de parking facilement et rapidement.
        </p>

        <!-- SEARCH FORM -->
        <?php if (isLoggedIn()): ?>
<form action="parkings.php" method="GET" class="search-box">

            <div class="form-group">
                <label>Localisation</label>
                <input
                    type="text"
                    name="ville"
                    placeholder="Ex: Casablanca"
                    required
                >
            </div>

            <div class="form-group">
                <label>Date d'arrivée</label>
                <input
                    type="date"
                    name="date"
                    id="date"
                    required
                >
            </div>

            <div class="form-group">
                <label>Heure d'arrivée</label>
                <input
                    type="time"
                    name="heure"
                    required
                >
            </div>

            <div class="form-group"><label>Heure de départ</label><input type="time" name="depart" required></div>

            <button type="submit" class="search-btn">
                Rechercher
            </button>

        </form>
<?php else: ?>
<p><a class="btn" href="login.php">Connexion</a> <a class="btn dark" href="register.php">Inscription</a></p>
<?php endif; ?>

    </div>

</section>


<!-- SERVICES -->
<section class="services" id="services">

    <div class="section-title">
        <span>POURQUOI PARKIGO ?</span>
        <h2>Un stationnement plus simple</h2>
        <p>Profitez d'une expérience de réservation rapide et sécurisée.</p>
    </div>

    <div class="service-container">
<a class="service-card" href="parkings.php"><div class="service-icon"><i data-lucide="map-pin"></i></div><h3>Recherche facile</h3><p>Trouvez les parkings disponibles près de votre destination.</p><span class="btn">Explorer les parkings</span></a>
<a class="service-card" href="reservation.php"><div class="service-icon"><i data-lucide="square-parking"></i></div><h3>Réservation rapide</h3><p>Réservez votre place en quelques clics et gagnez du temps.</p><span class="btn">Réserver maintenant</span></a>
<a class="service-card" href="map.php"><div class="service-icon"><i data-lucide="map"></i></div><h3>Parkings sur la carte</h3><p>Découvrez les parkings disponibles autour de vous grâce à notre carte interactive.</p><span class="btn">Explorer la carte</span></a>
</div>

</section>


<!-- ABOUT -->
<section class="about" id="about">

    <div>
        <span class="subtitle">À PROPOS DE NOUS</span>

        <h2>Votre place vous attend !</h2>

        <p>
            ParkiGo est une plateforme qui facilite
            la recherche et la réservation des places
            de stationnement.

            Notre objectif est de simplifier le
            stationnement et d'améliorer l'expérience
            des automobilistes.
        </p>

        <a href="register.php" class="register-btn">
            Rejoindre ParkiGo
        </a>
    </div>

<div class="contacts" id="contact"><h2>Contactez-nous</h2><div class="cards"><div class="card"><i data-lucide="building-2"></i><h3>Société</h3><p>ParkiGo SARL</p></div><div class="card"><i data-lucide="map-pin"></i><h3>Adresse</h3><p>25, Bd Zerktouni, 2ème étage, 20000 Casablanca, Maroc</p></div><div class="card"><i data-lucide="phone"></i><h3>Téléphone</h3><p>05 22 00 00 00</p></div><div class="card"><i data-lucide="smartphone"></i><h3>Mobile</h3><p>06 00 00 00 00</p></div><div class="card"><i data-lucide="printer"></i><h3>Fax</h3><p>05 22 00 00 01</p></div><div class="card"><i data-lucide="mail"></i><h3>Email</h3><p>contact@parkigo.ma</p></div><div class="card"><i data-lucide="clock"></i><h3>Horaires</h3><p>Lundi - Vendredi : 09:00 - 18:00</p></div></div></div>
</section>


<!-- FOOTER -->
<footer>

    <h2>ParkiGo.</h2>

    <p>
        © 2026 ParkiGo - Tous droits réservés.
    </p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/lucide@0.383.0/dist/umd/lucide.min.js"></script>
<script src="script.js"></script>

</body>
</html>
