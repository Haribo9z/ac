<?php 
require 'db_connect.php'; 

// 1. Récupération de l'article par le slug
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$query = $pdo->prepare("SELECT * FROM articles_comparaison WHERE slug = ?");
$query->execute([$slug]);
$article = $query->fetch();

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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <?php if($article['section_site'] == 'laboratoire'): ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php endif; ?>

    <style>
        :root { --aurum-blue: #0B243E; --aurum-gold: #C5A059; --bg-magazine: #FCFBF9; }
        body { background-color: #ffffff; }
        .magazine-body { background-color: var(--bg-magazine); padding-bottom: 1px; }
        .article-container-narrow { max-width: 850px; margin: 0 auto; padding: 0 25px; }
        .article-header { text-align: center; padding: 160px 0 60px; }
        .article-tag { display: block; color: var(--aurum-gold); font-weight: 700; text-transform: uppercase; letter-spacing: 5px; font-size: 0.8rem; margin-bottom: 25px; }
        .article-title { font-family: 'Playfair Display', serif; font-size: 3.8rem; color: var(--aurum-blue); line-height: 1.1; margin-bottom: 35px; letter-spacing: -1px; }
        .article-date { font-family: 'Montserrat', sans-serif; color: #888; font-style: italic; font-size: 0.95rem; letter-spacing: 1px; }
        .article-hero-img { width: 100%; max-width: 1100px; display: block; margin: 0 auto 80px; height: 600px; object-fit: cover; box-shadow: 0 30px 60px rgba(0,0,0,0.1); }
        .article-full-text { font-family: 'Montserrat', sans-serif; font-size: 1.2rem; color: #2c2c2c; line-height: 2.1; white-space: pre-line; text-align: justify; margin-bottom: 80px; }
        
        /* Lettrine */
        .article-full-text::first-letter { float: left; font-family: 'Playfair Display', serif; font-size: 5.5rem; line-height: 0.8; padding: 10px 20px 5px 0; color: var(--aurum-blue); font-weight: 700; }

        /* Style Spécifique Labo */
        .lab-box { background: #fff; padding: 40px; border: 1px solid #eee; margin-bottom: 50px; border-radius: 4px; }
        .vs-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; font-family: 'Playfair Display'; color: var(--aurum-blue); }
        .vs-badge { background: var(--aurum-gold); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }

        .article-cta-box { background-color: #ffffff; border: 1px solid #eee; border-top: 3px solid var(--aurum-gold); padding: 60px 40px; text-align: center; margin: 80px 0; }
        .btn-contact-article { display: inline-block; padding: 18px 45px; background-color: var(--aurum-gold); color: #ffffff !important; text-decoration: none; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; font-size: 0.85rem; }
    </style>
</head>
<body>

<?php include 'header.php'; // Ou copiez votre header ici ?>

<div class="magazine-body">
    <article>
        <div class="article-container-narrow">
            <header class="article-header">
                <span class="article-tag"><?php echo htmlspecialchars($article['categorie']); ?></span>
                <h1 class="article-title"><?php echo htmlspecialchars($article['titre']); ?></h1>
                <span class="article-date">PUBLIÉ LE <?php echo date('d/m/Y', strtotime($article['date_publication'])); ?></span>
            </header>
        </div>

        <img src="img/fond-magazine-default.jpg" class="article-hero-img" alt="Illustration Aurum">

        <div class="article-container-narrow">
            
            <?php if($article['section_site'] == 'laboratoire'): ?>
                <div class="lab-box">
                    <div class="vs-header">
                        <h3><?php echo htmlspecialchars($article['produit_gauche']); ?></h3>
                        <div class="vs-badge">VS</div>
                        <h3><?php echo htmlspecialchars($article['produit_droite']); ?></h3>
                    </div>
                    <canvas id="myLabChart"></canvas>
                    <script>
                        const ctx = document.getElementById('myLabChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: ['Départ', '5 ans', '10 ans', '15 ans', '20 ans'],
                                datasets: [
                                    { label: '<?php echo $article['produit_gauche']; ?>', data: [0, <?php echo $article['data_graphique_gauche']; ?>], borderColor: '#C5A059', tension: 0.3 },
                                    { label: '<?php echo $article['produit_droite']; ?>', data: [0, <?php echo $article['data_graphique_droite']; ?>], borderColor: '#0B243E', tension: 0.3 }
                                ]
                            }
                        });
                    </script>
                </div>
            <?php endif; ?>

            <div class="article-full-text">
                <?php echo nl2br($article['verdict_expert']); ?>
            </div>
            
            <section class="article-cta-box">
                <h3>Une question sur ce sujet ?</h3>
                <p>Nos conseillers sont à votre entière disposition pour vous répondre ou vous accompagner dans votre stratégie patrimoniale.</p>
                <a href="contact.html" class="btn-contact-article">Poser votre question</a>
            </section>

            <a href="javascript:history.back()" class="back-to-blog" style="display:block; text-align:center; margin-bottom:80px; text-decoration:none; color:var(--aurum-blue); font-weight:600;">
                <i class="fa-solid fa-arrow-left"></i> RETOUR AUX PUBLICATIONS
            </a>
        </div>
    </article>
</div>

<?php include 'footer.php'; // Ou copiez votre footer ici ?>

</body>
</html>