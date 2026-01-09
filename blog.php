<?php 
require 'db_connect.php'; 
// On récupère uniquement les articles de la section BLOG
$query = $pdo->prepare("SELECT * FROM articles_comparaison WHERE section_site = 'blog' ORDER BY date_publication DESC");
$query->execute();
$articles = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Articles et actualités | Aurum Conseil</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://www.google.com/recaptcha/api.js?render=6LfCfjwsAAAAAAnsQ2tnlFJI0rrw305aX56sRJE2"></script>
</head>

<body>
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
            <li><a href="blog.php">Blog</a></li> <li class="nav-auth-wrapper">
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

<main class="blog-main">
    <section class="blog-header">
        <div class="container">
            <h1>Articles et actualités</h1>
            <nav class="blog-filter-nav">
                <button class="filter-btn active" data-filter="all">Tout</button>
                <button class="filter-btn" data-filter="immobilier">Immobilier</button>
                <button class="filter-btn" data-filter="credit">Crédit</button>
                <button class="filter-btn" data-filter="epargne">Épargne</button>
                <button class="filter-btn" data-filter="defiscalisation">Défiscalisation</button>
                <button class="filter-btn" data-filter="fiscalite">Fiscalité</button>
                <button class="filter-btn" data-filter="prevoyance">Prévoyance</button>
                <button class="filter-btn" data-filter="placements">Placements financiers</button>
            </nav>
        </div>
    </section>

    <section class="blog-grid-section">
        <div class="container">
            <div class="blog-grid" id="blogGrid">
                <?php if (empty($articles)): ?>
                    <p style='text-align:center; padding: 50px; width:100%; color: #888;'>Les articles arrivent bientôt...</p>
                <?php else: ?>
                    <?php foreach($articles as $post): ?>
                        <article class="blog-card" data-category="<?php echo htmlspecialchars(strtolower($post['categorie'])); ?>">
                            <a href="article-details.php?slug=<?php echo $post['slug']; ?>" class="card-link">
                                <div class="card-image">
                                    <img src="img/blog-default.jpg" alt="<?php echo htmlspecialchars($post['titre']); ?>">
                                </div>
                                <div class="card-body">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                                        <span class="card-tag"><?php echo strtoupper(htmlspecialchars($post['categorie'])); ?></span>
                                        <span style="font-size: 0.85rem; color: #888; font-weight: 500;">
                                            <?php echo date('d/m/Y', strtotime($post['date_publication'])); ?>
                                        </span>
                                    </div>
                                    <h2 class="card-title" style="margin-top: 5px;"><?php echo htmlspecialchars($post['titre']); ?></h2>
                                    <p class="card-excerpt">
                                        <?php echo substr(strip_tags($post['verdict_expert']), 0, 120) . '...'; ?>
                                    </p>
                                </div>
                            </a>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<footer class="main-footer">
    <div class="footer-container">
        <div class="footer-bottom-bar">
            <div class="copyright">@2026 Aurum Conseil. Tous droits réservés.</div>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('filter-btn')) {
            const filter = e.target.getAttribute('data-filter');
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            e.target.classList.add('active');

            document.querySelectorAll('.blog-card').forEach(card => {
                const category = card.getAttribute('data-category');
                if (filter === 'all' || category === filter) {
                    card.style.display = 'block';
                    setTimeout(() => card.style.opacity = '1', 10);
                } else {
                    card.style.opacity = '0';
                    card.style.display = 'none';
                }
            });
        }
    });
</script>

<script src="main.js"></script>
</body>
</html>