<?php 
require 'db_connect.php'; 

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

$query = $pdo->prepare("SELECT * FROM articles_comparaison WHERE slug = ? AND section_site = 'laboratoire'");
$query->execute([$slug]);
$duel = $query->fetch();

if (!$duel) {
    header("Location: laboratoire.php"); // Redirige vers la liste si non trouvé
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($duel['titre']); ?> | Aurum Conseil</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="comparaison-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="lab-main-bg">

    <main class="arbitrage-detail-container">
        <header class="comp-header reveal">
            <a href="laboratoire.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Retour au Lab</a>
            <div class="category-badge"><?php echo htmlspecialchars($duel['categorie']); ?></div>
            <h1><?php echo htmlspecialchars($duel['titre']); ?></h1>
            <div class="comp-type-tag"><?php echo htmlspecialchars($duel['produit_gauche']); ?> vs <?php echo htmlspecialchars($duel['produit_droite']); ?></div>
        </header>

        <section class="comp-intro-grid reveal">
            <div class="intro-card">
                <h3><?php echo htmlspecialchars($duel['produit_gauche']); ?></h3>
                <p>Solution A de cet arbitrage comparatif.</p>
            </div>
            <div class="vs-circle">VS</div>
            <div class="intro-card">
                <h3><?php echo htmlspecialchars($duel['produit_droite']); ?></h3>
                <p>Solution B de cet arbitrage comparatif.</p>
            </div>
        </section>

        <section class="expert-verdict reveal">
            <div class="verdict-card">
                <h3><i class="fa-solid fa-shield-halved gold"></i> Analyse & Verdict Aurum Conseil</h3>
                <div id="expertText" style="line-height: 1.8;">
                    <?php echo nl2br($duel['verdict_expert']); ?>
                </div>
            </div>
        </section>

        <section class="chart-section reveal">
            <h3><i class="fa-solid fa-chart-line"></i> Projection de performance</h3>
            <canvas id="compChart"></canvas>
            <p class="chart-legend">Simulation basée sur les données de performance saisies dans l'outil d'arbitrage.</p>
        </section>

        <div style="text-align: center; margin-top: 40px;">
             <a href="contact.html" class="cta-contact" style="background: var(--aurum-gold); color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;">Demander une simulation personnalisée</a>
        </div>

        <footer class="comp-disclaimer" style="margin-top: 60px;">
            <p><strong>Avertissement :</strong> Investir comporte des risques de perte en capital. Les performances passées ne préjugent pas des performances futures. Cette analyse est fournie à titre informatif et ne constitue pas un conseil en investissement personnalisé.</p>
        </footer>
    </main>

    <script src="main.js"></script>
    
    <script>
        // On récupère le contexte du canvas
        const ctx = document.getElementById('compChart').getContext('2d');
        
        // Initialisation du graphique avec les données PHP
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Départ', '5 ans', '10 ans', '15 ans', '20 ans'],
                datasets: [
                    {
                        label: '<?php echo addslashes($duel['produit_gauche']); ?>',
                        data: [0, <?php echo $duel['data_graphique_gauche']; ?>],
                        borderColor: '#C5A059',
                        backgroundColor: 'rgba(197, 160, 89, 0.1)',
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: '<?php echo addslashes($duel['produit_droite']); ?>',
                        data: [0, <?php echo $duel['data_graphique_droite']; ?>],
                        borderColor: '#0b1b2b',
                        backgroundColor: 'rgba(11, 27, 43, 0.1)',
                        fill: true,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>