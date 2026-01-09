<?php 
require 'db_connect.php'; 
// On demande à la base : "Donne-moi les articles de la section BIBLIOTHEQUE"
$query = $pdo->prepare("SELECT * FROM articles_comparaison WHERE section_site = 'bibliotheque' ORDER BY date_publication DESC");
$query->execute();
$articles = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>La Bibliothèque des Fondamentaux | Aurum Conseil</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="ressources-style.css">
    <link rel="stylesheet" href="fondamentaux-style.css">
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

<main>
    <section class="pillar-hero">
        <div class="reveal">
            <a href="ressources.html" class="back-link"><i class="fa-solid fa-arrow-left"></i> Retour à l'Académie</a>
            <h1>La Bibliothèque des Fondamentaux</h1>
            <p>Comprendre les mécanismes essentiels pour bâtir votre stratégie.</p>
        </div>
    </section>

    <section class="articles-container">
        <div class="articles-grid" id="fondamentaux-grid">
            <?php if (empty($articles)): ?>
                <p style="text-align:center; grid-column: 1/-1;">Aucun guide disponible pour le moment.</p>
            <?php else: ?>
                <?php foreach($articles as $post): ?>
                    <article class="article-card reveal">
                        <div class="article-img">
                            <img src="img/fondamentaux-default.jpg" alt="<?php echo htmlspecialchars($post['titre']); ?>">
                        </div>
                        <div class="article-content">
                            <span class="article-category"><?php echo htmlspecialchars($post['categorie']); ?></span>
                            <h3><?php echo htmlspecialchars($post['titre']); ?></h3>
                            <p><?php echo substr(strip_tags($post['verdict_expert']), 0, 150); ?>...</p>
                            <a href="article-details.php?slug=<?php echo $post['slug']; ?>" class="article-link">
                                En savoir plus <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<footer class="main-footer">
    </footer>

<script src="main.js"></script>
<script>
    // GESTION RECAPTCHA FOOTER (Conservé)
    const footerForm = document.getElementById('footerContactForm');
    const footerBtn = document.getElementById('footerSubmitBtn');
    const footerStatus = document.getElementById('footerStatus');

    if (footerForm) {
        footerForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            footerBtn.disabled = true;
            grecaptcha.ready(function() {
                grecaptcha.execute('6LfCfjwsAAAAAAnsQ2tnlFJI0rrw305aX56sRJE2', {action: 'footer_coaching'}).then(function(token) {
                    document.getElementById('recaptchaResponseFooter').value = token;
                    const formData = new FormData(footerForm);
                    fetch(footerForm.action, { method: "POST", body: formData, headers: { 'Accept': 'application/json' } })
                    .then(response => { if (response.ok) { window.location.href = "merci.html"; } });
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