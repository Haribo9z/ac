<?php
require 'db_connect.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Préparation des données pour éviter les erreurs si les champs labo sont vides
        $produit_gauche = $_POST['produit_gauche'] ?? '';
        $graph_gauche = $_POST['graph_gauche'] ?? '';
        $produit_droite = $_POST['produit_droite'] ?? '';
        $graph_droite = $_POST['graph_droite'] ?? '';
        $categorie = $_POST['categorie'] ?? 'Actualité';

        $sql = "INSERT INTO articles_comparaison 
        (slug, section_site, categorie, titre, produit_gauche, produit_droite, data_graphique_gauche, data_graphique_droite, verdict_expert, date_publication) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['slug'], 
            $_POST['section_site'], 
            $categorie, 
            $_POST['titre'], 
            $produit_gauche, 
            $produit_droite, 
            $graph_gauche, 
            $graph_droite, 
            $_POST['verdict']
        ]);
        $message = "<div class='success'>✅ Publication réussie dans la section " . strtoupper($_POST['section_site']) . "</div>";
    } catch (Exception $e) {
        $message = "<div class='error'>❌ Erreur : " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Aurum Conseil</title>
    <style>
        body { font-family: 'Montserrat', sans-serif; background: #0b1b2b; color: white; padding: 20px; }
        .admin-box { background: white; color: #333; max-width: 900px; margin: auto; padding: 30px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        .section-select { background: #0b1b2b; color: white; padding: 20px; border-radius: 4px; margin-bottom: 20px; border-left: 5px solid #C5A059; }
        select, input, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: inherit;}
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btn-publier { background: #C5A059; color: white; border: none; padding: 20px; width: 100%; cursor: pointer; font-weight: bold; font-size: 1.1em; margin-top: 20px; transition: 0.3s; }
        .btn-publier:hover { background: #0b1b2b; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        
        /* Zone spécifique au laboratoire cachée par défaut */
        #lab-options { 
            display: none; 
            border: 2px dashed #C5A059; 
            padding: 20px; 
            margin-top: 20px; 
            background: #fffcf5;
        }
    </style>
</head>
<body>

<div class="admin-box">
    <h1 style="color:#0b1b2b; border-bottom: 2px solid #eee; padding-bottom: 10px;">Rédaction de contenu</h1>
    <?php echo $message; ?>

    <form method="POST">
        <div class="section-select">
            <label><strong>1. Choisissez la destination :</strong></label>
            <select name="section_site" id="sectionSelector" onchange="toggleLabOptions()" required>
                <option value="blog">✍️ Blog (Actualités)</option>
                <option value="bibliotheque">📚 Bibliothèque (Fondamentaux)</option>
                <option value="laboratoire">🧪 Laboratoire (Comparaisons & Graphiques)</option>
            </select>
        </div>

        <div class="grid">
            <div>
                <label>Titre de l'article</label>
                <input type="text" name="titre" placeholder="Ex: Pourquoi investir dans l'Or ?" required>
            </div>
            <div>
                <label>Catégorie</label>
                <input type="text" name="categorie" placeholder="Ex: Fiscalité, Retraite...">
            </div>
        </div>

        <div class="grid">
            <div>
                <label>Slug (URL sans espace ni accent)</label>
                <input type="text" name="slug" placeholder="ex: mon-article-fiscalite" required>
            </div>
        </div>

        <div id="lab-options">
            <h3 style="color:#C5A059; margin-top:0;">📈 Configuration du Comparatif</h3>
            <div class="grid">
                <div>
                    <label>Produit A (Gauche)</label>
                    <input type="text" name="produit_gauche" placeholder="Ex: Assurance Vie">
                    <label>Données Graphique A (virgules)</label>
                    <input type="text" name="graph_gauche" placeholder="Ex: 100, 150, 300, 450">
                </div>
                <div>
                    <label>Produit B (Droite)</label>
                    <input type="text" name="produit_droite" placeholder="Ex: PER">
                    <label>Données Graphique B (virgules)</label>
                    <input type="text" name="graph_droite" placeholder="Ex: 100, 120, 250, 500">
                </div>
            </div>
        </div>

        <label style="display:block; margin-top:20px;"><strong>Corps de l'article / Verdict de l'expert :</strong></label>
        <textarea name="verdict" rows="15" placeholder="Écrivez votre texte ici..."></textarea>

        <button type="submit" class="btn-publier">METTRE EN LIGNE IMMÉDIATEMENT</button>
    </form>
</div>

<script>
    /**
     * Cette fonction affiche ou cache les options de graphique
     * si l'utilisateur sélectionne "Laboratoire"
     */
    function toggleLabOptions() {
        const selector = document.getElementById('sectionSelector');
        const labSection = document.getElementById('lab-options');
        
        if (selector.value === 'laboratoire') {
            labSection.style.display = 'block';
        } else {
            labSection.style.display = 'none';
        }
    }

    // Exécuter au chargement pour vérifier la sélection par défaut
    window.onload = toggleLabOptions;
</script>

</body>
</html>