/**
 * ============================================================
 * AURUM CONSEIL - GESTION DE LA NAVIGATION PAR ONGLETS
 * ============================================================
 */

/**
 * Fonction principale pour basculer entre les onglets
 * @param {Event|null} evt - L'événement de clic (peut être nul si appelé via URL)
 * @param {string} tabName - L'ID de l'onglet à afficher
 */
function switchTab(evt, tabName) {
    // 1. On cache tous les contenus d'onglets avec une sécurité
    const contents = document.getElementsByClassName("tab-content");
    for (let i = 0; i < contents.length; i++) {
        contents[i].style.display = "none";
        contents[i].classList.remove("active");
    }

    // 2. On désactive l'état "active" de tous les boutons
    const buttons = document.getElementsByClassName("tab-btn");
    for (let i = 0; i < buttons.length; i++) {
        buttons[i].classList.remove("active");
    }

    // 3. On affiche l'onglet demandé
    const activeTab = document.getElementById(tabName);
    if (activeTab) {
        activeTab.style.display = "block";
        activeTab.classList.add("active");
    }

    // 4. Gestion de l'état visuel du bouton
    if (evt) {
        // Cas d'un clic direct
        evt.currentTarget.classList.add("active");
    } else {
        // Cas d'un chargement via URL (ancre #)
        const targetBtn = document.querySelector(`button[onclick*="'${tabName}'"]`);
        if (targetBtn) {
            targetBtn.classList.add("active");
        }
    }
}

/**
 * Initialisation intelligente au chargement de la page
 * Gère soit l'onglet par défaut (épargne), soit l'onglet précisé dans l'URL (#)
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Analyse de l'URL pour trouver une ancre (ex: #fiscalite)
    const hash = window.location.hash.replace('#', '').toLowerCase();
    
    // 2. Liste des onglets autorisés (doit correspondre aux IDs de votre HTML)
    const validTabs = ['epargne', 'immobilier', 'fiscalite', 'coaching'];

    // 3. Logique d'affichage au démarrage
    if (hash && validTabs.includes(hash)) {
        // Si une ancre valide est présente, on ouvre cet onglet spécifiquement
        switchTab(null, hash);
        
        // Petit délai pour le scroll si la page est longue (confort utilisateur)
        setTimeout(() => {
            const targetBtn = document.querySelector(`button[onclick*="'${hash}'"]`);
            if (targetBtn) {
                targetBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }, 300);
    } else {
        // Sinon, on applique le comportement par défaut : onglet épargne
        switchTab(null, 'epargne');
    }
});