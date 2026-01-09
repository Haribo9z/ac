<?php 
require 'db_connect.php'; 

// 1. On récupère le slug (identifiant texte) depuis l'URL
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

// 2. On cherche l'article dans la base de données
$query = $pdo->prepare("SELECT * FROM articles_comparaison WHERE slug = ?");
$query->execute([$slug]);
$article = $query->fetch();

// 3. Si l'article n'existe pas, on redirige
if (!$article) {
    header("Location: blog.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($article['titre']); ?> | Aurum Conseil</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="article-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://www.google.com/recaptcha/api.js?render=6LfCfjwsAAAAAAnsQ2tnlFJI0rrw305aX56sRJE2"></script>
</head>

<body class="academy-body">

<header class="main-header">
    <nav class="nav-container">
        <ul class="nav-group left-nav">
            <li class="has-dropdown">
                <a href="#" class="dropdown-toggle">Le Cabinet <i class="fa-solid fa-chevron-down"></i></a>
                <ul class="dropdown">
                    <li><a href="histoire.html">Notre histoire</a></li>
                    <li><a href="adn.html">Notre ADN</a></li>
                    <li><a href="engagements.html">Nos engagements</a></li>
                </ul>
            </li>
            <li class="has-dropdown">
                <a href="#">Nos Services <i class="fa-solid fa-chevron-down"></i></a>
                <ul class="dropdown">
                    <li><a href="assistance.html">Assistance Administrative</a></li>
                    <li><a href="coaching.html">Coaching Budgétaire</a></li>
                    <li><a href="prévoyance.html">Bilan de Prévoyance</a></li>
                    <li><a href="accompagnement.html">Accompagnement Frontaliers</a></li>
                    <li><a href="audit.html">Audit Patrimonial</a></li>
                </ul>
            </li>
        </ul>

        <div class="header-center">
            <div class="logo">
                <a href="index.html"><img src="img/logo-svg.svg" alt="Aurum Conseil"></a>
            </div>
            <p class="header-slogan">Maîtrisez votre présent, bâtissez votre avenir.</p>
        </div>

        <ul class="nav-group right-nav">
            <li><a href="ressources.html">Ressources</a></li>
            <li><a href="blog.php">Blog</a></li>
            <li class="nav-auth-wrapper">
                <a href="contact.html" class="cta-contact">Contact</a>
                <a href="login-hub.html" class="btn-hub-minimal">
                    <i class="fa-solid fa-crown"></i> Accès Client Privé
                </a>
            </li>
        </ul>

        <div id="mobile-menu-btn" class="burger">
            <span></span><span></span><span></span>
        </div>
    </nav>
</header>

<main id="article-view">
    
    <section class="product-hero-banner" id="heroBanner" style="background-image: linear-gradient(rgba(255, 255, 255, 0.88), rgba(255, 255, 255, 0.95)), url('img/fond-default.jpg'); background-size: cover; background-position: center;">
        <div class="container">
            <nav class="article-breadcrumb">
                <a href="ressources.html" class="breadcrumb-link">Ressources</a> <i class="fa-solid fa-chevron-right"></i> 
                <span><?php echo htmlspecialchars($article['categorie']); ?></span>
            </nav>
            <h1 class="product-title"><?php echo htmlspecialchars($article['titre']); ?></h1>
            <p class="product-description">Publié le <?php echo date('d/m/Y', strtotime($article['date_publication'])); ?></p>
            <a href="contact.html" class="cta-expert-gold">Échanger avec un expert</a>
        </div>
    </section>

    <section class="article-layout container">
        
        <div class="main-content-area">
            <article class="article-body">
                <?php echo nl2br($article['verdict_expert']); ?>
            </article>
            
            <div class="article-disclaimer">
                <p><strong>Avertissement :</strong> Investir comporte des risques. Les performances passées ne préjugent pas des performances futures.</p>
            </div>
        </div>

        <aside class="sidebar-sticky-area">
            <div class="sticky-wrapper">
                <div class="pros-cons-card">
                    <div class="pc-header pros-h">Focus</div>
                    <ul class="pc-list">
                        <li>Information vérifiée</li>
                        <li>Analyse Aurum Conseil</li>
                        <li>Stratégie <?php echo htmlspecialchars($article['categorie']); ?></li>
                    </ul>
                    
                    <a href="contact.html" class="sidebar-appointment-btn">Prendre un rendez-vous</a>
                </div>
            </div>
        </aside>

    </section>

    <section class="article-footer-cta-section">
        <div class="container">
            <div class="article-footer-cta">
                <h3>Cet article vous a plu ?</h3>
                <p>Nos conseillers sont à votre disposition pour approfondir ces points selon votre situation personnelle.</p>
                <a href="contact.html" class="btn-gold-large">Prendre un rendez-vous</a>
            </div>
        </div>
    </section>

</main>

<footer class="main-footer">
    </footer>

<script src="main.js"></script>

<script>
    // Uniquement le script Recaptcha et Clarity ici. Le chargement d'article est fait en PHP plus haut.
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "ut57n7yi1r");
</script>
</body>
</html>