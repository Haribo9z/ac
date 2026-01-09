<?php 
require 'db_connect.php'; 
// On récupère uniquement les articles de la section LABORATOIRE
$query = $pdo->prepare("SELECT * FROM articles_comparaison WHERE section_site = 'laboratoire' ORDER BY date_publication DESC");
$query->execute();
$articles = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Le Laboratoire de Comparaison | Aurum Conseil</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="ressources-style.css">
    <link rel="stylesheet" href="comparaison-style.css">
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
        <br>

        <ul class="nav-group right-nav">
            <li><a href="ressources.html">Ressources</a></li>
            <li><a href="blog.php">Blog</a></li>
            <a href="contact.html" class="cta-contact">Contact</a>
          
        </ul>

        <div id="mobile-menu-btn" class="burger">
            <span></span><span></span><span></span>
        </div>
    </nav>
</header>


<main class="lab-main-bg">
    <section class="lab-hero">
        <div class="reveal">
            <a href="ressources.html" class="back-link"><i class="fa-solid fa-arrow-left"></i> Retour à l'Académie</a>
            <h1>Le Laboratoire de Comparaison</h1>
            <p>Arbitrez entre les meilleures stratégies et produits du marché.</p>
        </div>
    </section>

    <section class="duels-container" id="duelContainer">
        <?php if (empty($articles)): ?>
            <div class="loader-lab">Aucun arbitrage disponible pour le moment...</div>
        <?php else: ?>
            <?php foreach($articles as $duel): ?>
                <div class="duel-row">
                    <div class="duel-box" style="background-image: url('img/fond-lab-default.jpg')">
                        <div class="duel-overlay"></div>
                        <div class="duel-inner">
                            <span class="tagline">Solution A</span>
                            <h3><?php echo htmlspecialchars($duel['produit_gauche']); ?></h3>
                        </div>
                    </div>
                    
                    <div class="duel-vs">VS</div>
                    
                    <div class="duel-box" style="background-image: url('img/fond-lab-default.jpg')">
                        <div class="duel-overlay"></div>
                        <div class="duel-inner">
                            <span class="tagline">Solution B</span>
                            <h3><?php echo htmlspecialchars($duel['produit_droite']); ?></h3>
                        </div>
                    </div>
                    
                    <div class="duel-content">
                        <h4><?php echo htmlspecialchars($duel['titre']); ?></h4>
                        <p><?php echo substr(strip_tags($duel['verdict_expert']), 0, 160); ?>...</p>
                        <a href="article-details.php?slug=<?php echo $duel['slug']; ?>" class="btn-lab">Accéder à l'arbitrage</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>

<div class="footer-separator"></div>

<footer class="main-footer">
    </footer>

<script src="main.js"></script>

<script>
    // Script reCAPTCHA pour le footer (existant)
    const footerForm = document.getElementById('footerContactForm');
    if (footerForm) {
        footerForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            grecaptcha.ready(function() {
                grecaptcha.execute('6LfCfjwsAAAAAAnsQ2tnlFJI0rrw305aX56sRJE2', {action: 'footer_coaching'}).then(function(token) {
                    document.getElementById('recaptchaResponseFooter').value = token;
                    const formData = new FormData(footerForm);
                    fetch(footerForm.action, { method: "POST", body: formData, headers: { 'Accept': 'application/json' }})
                    .then(response => { if (response.ok) window.location.href = "merci.html"; });
                });
            });
        });
    }

    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "ut57n7yi1r");
</script>

</body>
</html>