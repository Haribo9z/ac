// --- CONFIGURATION DU POPUP AURUM ---
var simulationFaite = false;
var feedbackDejaFait = false;
var destinationApresFeedback = "";

// Injection automatique du HTML et du CSS dès que la page charge
(function() {
    const css = `
        #popupOverlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(11, 27, 43, 0.4); backdrop-filter: blur(2px); z-index: 10000;
        }
        #feedbackPopup {
            display: none; position: fixed; bottom: 30px; right: 30px; width: 320px; 
            background: white; border-radius: 20px; padding: 25px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.2); border: 2px solid #C5A059; z-index: 10001;
            animation: slideIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            font-family: 'Montserrat', sans-serif;
        }
        #feedbackPopup h4 { margin: 0 0 10px 0; font-family: 'Playfair Display', serif; color: #0B1B2B; font-size: 1.1rem; }
        #feedbackPopup p { font-size: 0.85rem; margin-bottom: 20px; color: #555; }
        @keyframes slideIn { from { transform: translateX(120%) scale(0.8); opacity: 0; } to { transform: translateX(0) scale(1); opacity: 1; } }
    `;

    const html = `
        <div id="popupOverlay"></div>
        <div id="feedbackPopup">
            <h4>Simulation utile ?</h4>
            <p>Avez-vous obtenu les informations que vous cherchiez sans erreur ?</p>
            <div style="display: flex; gap: 10px;">
                <button onclick="closeFeedback('oui')" style="flex:1; background: #0B1B2B; color:white; border:none; padding:12px; border-radius:50px; cursor:pointer; font-weight:600;">OUI</button>
                <button onclick="closeFeedback('non')" style="flex:1; background: #f0f0f0; color:#0B1B2B; border:none; padding:12px; border-radius:50px; cursor:pointer; font-weight:600;">NON</button>
            </div>
        </div>
    `;

    // Insertion dans la page
    const styleEl = document.createElement('style'); styleEl.innerHTML = css; document.head.appendChild(styleEl);
    const divEl = document.createElement('div'); divEl.innerHTML = html; document.body.appendChild(divEl);
})();

// Fonctions de contrôle
function verifierSortieRetour(destination) {
    if (simulationFaite && !feedbackDejaFait) {
        document.getElementById('popupOverlay').style.display = 'block';
        document.getElementById('feedbackPopup').style.display = 'block';
        destinationApresFeedback = destination;
    } else {
        window.location.href = destination;
    }
}

function closeFeedback(reponse) {
    feedbackDejaFait = true;
    document.getElementById('feedbackPopup').style.display = 'none';
    document.getElementById('popupOverlay').style.display = 'none';
    if (destinationApresFeedback) window.location.href = destinationApresFeedback;
}