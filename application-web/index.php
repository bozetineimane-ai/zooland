<?php
session_start();

if (isset($_SESSION['connected']) && $_SESSION['connected'] === true) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo'Land - Accueil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="landing-page">

    <div class="video-background">
        <video autoplay muted loop playsinline>
            <source src="videos/vd.mp4" type="video/mp4">
            Votre navigateur ne supporte pas la vidéo HTML5.
        </video>
    </div>

    <header class="public-header">
        <div class="container nav-wrap">
            <a href="index.php" class="logo">
                <span class="logo-icon">🐾</span>
                <span>Zoo'Land</span>
            </a>

            <nav class="public-nav">
                <a href="index.php">Accueil</a>
                <a href="animaux_public.php">Animaux</a>
                <a href="parrainages_public.php">Parrainages</a>
                <a href="login.php" class="nav-login">Espace personnel</a>
            </nav>

            <button class="menu-btn" id="menuBtn" type="button">☰</button>
        </div>

        <div class="mobile-nav" id="mobileNav">
            <a href="index.php">Accueil</a>
            <a href="animaux_public.php">Animaux</a>
            <a href="parrainages_public.php">Parrainages</a>
            <a href="login.php">Espace personnel</a>
        </div>
    </header>

    <main>
        <section class="hero-home">
            <div class="container hero-inner">
                <div class="hero-text-box">
                    <span class="hero-tag">Bienvenue au Zoo'Land</span>
                    <h1>Découvrez l’univers du zoo dans une ambiance immersive et moderne</h1>
                    <p>
                        Explorez nos animaux, découvrez les parrainages disponibles et consultez
                        les horaires d’ouverture du zoo.
                    </p>

                    <div class="hero-actions">
                        <a href="animaux_public.php" class="btn btn-primary">Voir les animaux</a>
                        <a href="parrainages_public.php" class="btn btn-secondary">Voir les parrainages</a>
                    </div>

                    <div class="hero-stats">
                        <div class="stat-card">
                            <strong>50+</strong>
                            <span>Animaux</span>
                        </div>
                        <div class="stat-card">
                            <strong>30</strong>
                            <span>Espèces</span>
                        </div>
                        <div class="stat-card">
                            <strong>10</strong>
                            <span>Zones</span>
                        </div>
                    </div>
                </div>

                <div class="hero-side-cards">
                    <a href="animaux_public.php" class="glass-card">
                        <div class="glass-icon">🦁</div>
                        <div>
                            <h3>Animaux</h3>
                            <p>Consultez les animaux et leurs espèces.</p>
                        </div>
                    </a>

                    <a href="#horaires" class="glass-card">
                        <div class="glass-icon">🕒</div>
                        <div>
                            <h3>Horaires</h3>
                            <p>Consultez les heures d’ouverture et de fermeture.</p>
                        </div>
                    </a>

                    <a href="login.php" class="glass-card">
                        <div class="glass-icon">🔐</div>
                        <div>
                            <h3>Espace personnel</h3>
                            <p>Connexion réservée au personnel du zoo.</p>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <section class="home-hours" id="horaires">
            <div class="container">
                <h2>Horaires d’ouverture</h2>
                <p class="section-subtitle">
                    Le zoo vous accueille toute la semaine
                </p>

                <div class="hours-grid">
                    <div class="hours-card">
                        <h3>Lundi</h3>
                        <p>09h00 - 18h00</p>
                    </div>
                    <div class="hours-card">
                        <h3>Mardi</h3>
                        <p>09h00 - 18h00</p>
                    </div>
                    <div class="hours-card">
                        <h3>Mercredi</h3>
                        <p>09h00 - 18h00</p>
                    </div>
                    <div class="hours-card">
                        <h3>Jeudi</h3>
                        <p>09h00 - 18h00</p>
                    </div>
                    <div class="hours-card">
                        <h3>Vendredi</h3>
                        <p>09h00 - 18h00</p>
                    </div>
                    <div class="hours-card">
                        <h3>Samedi</h3>
                        <p>10h00 - 19h00</p>
                    </div>
                    <div class="hours-card">
                        <h3>Dimanche</h3>
                        <p>10h00 - 19h00</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="animals-preview">
            <div class="container">
                <h2>Nos animaux</h2>
                <p class="section-subtitle">
                    Découvrez les animaux présents au Zoo'Land
                </p>

                <div class="animals-grid">
                    <div class="animal-preview-card">
                        <img src="images/aigle.jpg" alt="Aigle">
                        <div class="animal-preview-label">Aigle</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/autruche.jpg" alt="Autruche">
                        <div class="animal-preview-label">Autruche</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/bison.jpg" alt="Bison">
                        <div class="animal-preview-label">Bison</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/cerf.jpg" alt="Cerf">
                        <div class="animal-preview-label">Cerf</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/chameau.jpg" alt="Chameau">
                        <div class="animal-preview-label">Chameau</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/cheval.jpg" alt="Cheval">
                        <div class="animal-preview-label">Cheval</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/chimpanzé.jpg" alt="Chimpanzé">
                        <div class="animal-preview-label">Chimpanzé</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/crocodile.jpg" alt="Crocodile">
                        <div class="animal-preview-label">Crocodile</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/dragon_de_Komodo.jpg" alt="Dragon de Komodo">
                        <div class="animal-preview-label">Dragon de Komodo</div>
                    </div>

                   

                    <div class="animal-preview-card">
                        <img src="images/elephant.jpg" alt="Éléphant">
                        <div class="animal-preview-label">Éléphant</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/flament_rose.jpg" alt="Flamant rose">
                        <div class="animal-preview-label">Flamant rose</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/giraffe.jpg" alt="Girafe">
                        <div class="animal-preview-label">Girafe</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/gorille.jpg" alt="Gorille">
                        <div class="animal-preview-label">Gorille</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/kangourou.jpg" alt="Kangourou">
                        <div class="animal-preview-label">Kangourou</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/koala.jpg" alt="Koala">
                        <div class="animal-preview-label">Koala</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/leopard.jpg" alt="Léopard">
                        <div class="animal-preview-label">Léopard</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/lion.jpg" alt="Lion">
                        <div class="animal-preview-label">Lion</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/lionne.jpg" alt="Lionne">
                        <div class="animal-preview-label">Lionne</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/loup.jpg" alt="Loup">
                        <div class="animal-preview-label">Loup</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/moufette.jpg" alt="Moufette">
                        <div class="animal-preview-label">Moufette</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/nm.jpg" alt="Cygne">
                        <div class="animal-preview-label">Cygne</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/otarie.jpg" alt="Otarie">
                        <div class="animal-preview-label">Otarie</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/ours.jpg" alt="Ours">
                        <div class="animal-preview-label">Ours</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/panda.jpg" alt="Panda">
                        <div class="animal-preview-label">Panda</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/paon.jpg" alt="Paon">
                        <div class="animal-preview-label">Paon</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/raton_laveur.jpg" alt="Raton laveur">
                        <div class="animal-preview-label">Raton laveur</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/renard.jpg" alt="Renard">
                        <div class="animal-preview-label">Renard</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/rhinoceros.jpg" alt="Rhinocéros">
                        <div class="animal-preview-label">Rhinocéros</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/serpant.jpg" alt="Serpent">
                        <div class="animal-preview-label">Serpent</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/singe.jpg" alt="Singe">
                        <div class="animal-preview-label">Singe</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/suricate.jpg" alt="Suricate">
                        <div class="animal-preview-label">Suricate</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/tapir.jpg" alt="Tapir">
                        <div class="animal-preview-label">Tapir</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/tigre.jpg" alt="Tigre">
                        <div class="animal-preview-label">Tigre</div>
                    </div>

                    <div class="animal-preview-card">
                        <img src="images/tortue.jpg" alt="Tortue">
                        <div class="animal-preview-label">Tortue</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        const menuBtn = document.getElementById('menuBtn');
        const mobileNav = document.getElementById('mobileNav');

        if (menuBtn && mobileNav) {
            menuBtn.addEventListener('click', () => {
                mobileNav.classList.toggle('open');
            });
        }
    </script>
</body>
</html>
