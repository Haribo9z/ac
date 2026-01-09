/* ============================================================
   MAIN.JS - AURUM IA AMÉLIORÉ (CLAUDE API + CONSENTEMENT)
   ============================================================ */

// ------------------------- 0. REVEAL ON SCROLL -------------------------
const revealOnScroll = () => {
    const reveals = document.querySelectorAll('.reveal');
    reveals.forEach(reveal => {
        const windowHeight = window.innerHeight;
        const elementTop = reveal.getBoundingClientRect().top;
        const elementVisible = 100;
        if (elementTop < windowHeight - elementVisible) {
            reveal.classList.add('active');
        }
    });
};

// ------------------------- 0b. DONNÉES NAVIGATION AURUM -------------------------
const AURUM_NAV_DATA = {
    pages: {
        "simulateur": "simulateurs.html",
        "fiscalité": "simulateur-fiscalite.html",
        "immobilier": "simulateur-immobilier.html",
        "contact": "contact.html",
        "blog": "blog.html",
        "audit": "audit-tresorerie.html",
        "accueil": "index.html"
    }
};

// ------------------------- DOM CONTENT LOADED -------------------------
document.addEventListener('DOMContentLoaded', () => {

    // 1. MENU MOBILE - VERSION AMÉLIORÉE
    const burger = document.getElementById('mobile-menu-btn');
    const header = document.querySelector('.main-header');
    const dropdownToggles = document.querySelectorAll('.has-dropdown > a');

    if (burger) {
        burger.addEventListener('click', () => {
            burger.classList.toggle('open');
            header.classList.toggle('mobile-menu-active');
            
            // Bloquer/débloquer le scroll du body
            document.body.style.overflow = header.classList.contains('mobile-menu-active') ? 'hidden' : 'auto';
            
            // Fermer tous les sous-menus quand on ferme le menu
            if (!header.classList.contains('mobile-menu-active')) {
                document.querySelectorAll('.has-dropdown').forEach(item => {
                    item.classList.remove('open-accordion');
                });
            }
        });
    }

    // Gestion améliorée des sous-menus (accordéon)
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            if (window.innerWidth <= 1024) {
                e.preventDefault(); // Empêcher le lien de fonctionner
                
                const parent = toggle.parentElement;
                const wasOpen = parent.classList.contains('open-accordion');
                
                // Fermer tous les autres sous-menus
                document.querySelectorAll('.has-dropdown').forEach(item => {
                    if (item !== parent) {
                        item.classList.remove('open-accordion');
                    }
                });
                
                // Toggle le sous-menu actuel
                if (wasOpen) {
                    parent.classList.remove('open-accordion');
                } else {
                    parent.classList.add('open-accordion');
                }
            }
        });
    });

    // Fermer le menu quand on clique sur un lien (sauf les liens avec dropdown)
    document.querySelectorAll('.nav-group a:not(.has-dropdown > a)').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 1024 && header.classList.contains('mobile-menu-active')) {
                burger.classList.remove('open');
                header.classList.remove('mobile-menu-active');
                document.body.style.overflow = 'auto';
                
                // Fermer tous les sous-menus
                document.querySelectorAll('.has-dropdown').forEach(item => {
                    item.classList.remove('open-accordion');
                });
            }
        });
    });

    // Réinitialiser l'état du menu lors du redimensionnement de la fenêtre
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            if (window.innerWidth > 1024) {
                // Réinitialiser le menu si on passe en mode desktop
                burger.classList.remove('open');
                header.classList.remove('mobile-menu-active');
                document.body.style.overflow = 'auto';
                
                document.querySelectorAll('.has-dropdown').forEach(item => {
                    item.classList.remove('open-accordion');
                });
            }
        }, 250);
    });

    // 2. SLIDER
    let slideIndex = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');

    if (slides.length > 0) {
        const showSlides = () => {
            slides.forEach(s => s.classList.remove('active'));
            dots.forEach(d => d.classList.remove('active'));
            slides[slideIndex].classList.add('active');
            if (dots[slideIndex]) dots[slideIndex].classList.add('active');
            slideIndex = (slideIndex + 1) % slides.length;
        };
        showSlides();
        setInterval(showSlides, 5000);
    }

    // 3. SCROLL & STICKY
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll();

    // 4. INIT MODULES
    initConsentPopup();  // Popup obligatoire en premier
    initReCAPTCHA();
    initGlobalSidebar(); 
    initAurumAI();       
});

// ------------------------- RECAPTCHA -------------------------
function initReCAPTCHA() {
    if (typeof grecaptcha !== 'undefined') {
        grecaptcha.ready(function() {
            grecaptcha.execute('6LfCfjwsAAAAAAnsQ2tnlFJI0rrw305aX56sRJE2', {action: 'homepage'}).then(function(token) {
                const footerToken = document.getElementById('recaptchaResponseFooter');
                if (footerToken) footerToken.value = token;
            });
        });
    }
}

// ------------------------- POPUP CONSENTEMENT COOKIES (BAS GAUCHE) -------------------------
function initConsentPopup() {
    const consent = localStorage.getItem('aurum-cookies-consent');
    
    // Si déjà consenti, ne rien afficher
    if (consent === 'accepted' || consent === 'declined') return;

    // Overlay transparent qui fige le site
    const overlay = document.createElement('div');
    overlay.id = 'consent-overlay';
    overlay.style.cssText = `
        position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
        background: rgba(0, 0, 0, 0.3); z-index: 999998; 
        backdrop-filter: blur(4px);
        pointer-events: all;
    `;

    // Popup cookies en bas à gauche (responsive)
    const popup = document.createElement('div');
    popup.id = 'cookie-consent-popup';
    popup.style.cssText = `
        position: fixed; bottom: 30px; left: 30px; 
        background: white; max-width: 420px; width: auto;
        padding: 30px; border-radius: 16px; 
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        font-family: 'Montserrat', sans-serif;
        z-index: 999999;
        animation: slideInLeft 0.5s ease-out;
        border: 1px solid #e5e7eb;
    `;

    popup.innerHTML = `
        <div style="margin-bottom: 20px;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
                <div style="font-size: 2rem;">🍪</div>
                <h3 style="margin: 0; color: #1f2937; font-size: 18px; font-weight: 700;">
                    Cookies & Confidentialité
                </h3>
            </div>
            <p style="font-size: 14px; color: #6b7280; line-height: 1.6; margin: 0;">
                Nous utilisons des cookies pour améliorer votre expérience de navigation 
                et analyser le trafic de notre site. En continuant, vous acceptez notre 
                utilisation des cookies.
            </p>
        </div>
        
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button id="cookie-accept" style="
                background: #0B243E; color: white; border: none; 
                padding: 12px 24px; cursor: pointer; border-radius: 8px; 
                font-weight: 600; font-size: 14px; 
                transition: 0.3s; flex: 1; min-width: 140px;
            ">
                Accepter
            </button>
            <button id="cookie-decline" style="
                background: white; color: #6b7280; border: 2px solid #e5e7eb; 
                padding: 12px 24px; cursor: pointer; border-radius: 8px;
                font-weight: 600; font-size: 14px; transition: 0.3s;
                flex: 1; min-width: 140px;
            ">
                Refuser
            </button>
        </div>
        
        <a href="politique-confidentialite.html" style="
            display: block; margin-top: 15px; font-size: 12px; 
            color: #9ca3af; text-decoration: underline; text-align: center;
        ">
            En savoir plus sur notre politique de confidentialité
        </a>
    `;

    // Animation CSS
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutLeft {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(-100%); opacity: 0; }
        }
        #cookie-accept:hover {
            background: #1a3a5c !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(11, 36, 62, 0.3);
        }
        #cookie-decline:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }
        
        /* Responsive - Popup cookies */
        @media (max-width: 768px) {
            #cookie-consent-popup {
                bottom: 15px !important; 
                left: 15px !important; 
                right: 15px !important;
                width: auto !important; 
                max-width: none !important;
                padding: 20px !important;
            }
        }
        
        @media (max-width: 480px) {
            #cookie-consent-popup {
                bottom: 10px !important; 
                left: 10px !important; 
                right: 10px !important;
                padding: 18px !important;
            }
        }
        
        /* Masquer le badge reCAPTCHA en mobile/tablette */
        @media (max-width: 1024px) {
            .grecaptcha-badge {
                display: none !important;
            }
        }
    `;
    document.head.appendChild(style);

    document.body.appendChild(overlay);
    document.body.appendChild(popup);

    // Bloquer le scroll
    document.body.style.overflow = 'hidden';

    // Gestion des boutons
    const handleConsent = (choice) => {
        localStorage.setItem('aurum-cookies-consent', choice);
        
        // Animation de sortie
        popup.style.animation = 'slideOutLeft 0.4s ease-in';
        overlay.style.opacity = '0';
        overlay.style.transition = 'opacity 0.4s ease';
        
        setTimeout(() => {
            overlay.remove();
            popup.remove();
            document.body.style.overflow = '';
            
            // Déclencher l'apparition d'Aurum après consentement
            if (window.triggerAurumWelcome) {
                setTimeout(() => window.triggerAurumWelcome(), 500);
            }
        }, 400);
    };

    document.getElementById('cookie-accept').onclick = () => handleConsent('accepted');
    document.getElementById('cookie-decline').onclick = () => handleConsent('declined');
}

// ------------------------- SIDEBAR INTERACTIVE -------------------------
function initGlobalSidebar() {
    const style = document.createElement('style');
    style.textContent = `
        :root { --aurum-gold: #C5A059; --aurum-navy: #0B243E; }
        #side-nav-bar { 
            position: fixed; right: 0; top: 50%; transform: translateY(-50%); 
            z-index: 99998;
            height: 220px; width: 15px; background: var(--aurum-gold); 
            border-radius: 20px 0 0 20px; border: 1px solid rgba(255,255,255,0.3); 
            box-shadow: -2px 0 15px rgba(0,0,0,0.2); transition: all 0.4s ease-in-out; 
            cursor: pointer; overflow: hidden; display: flex; align-items: center;
        }
        #side-nav-bar:hover, #side-nav-bar.is-open { width: 200px; background: white; }
        
        #aurum-greeting { 
            position: absolute; right: 110%; top: 50%; transform: translateY(-50%); 
            background: white; color: #1f2937; padding: 20px; 
            border-radius: 16px; width: 320px; font-size: 14px; 
            opacity: 0; visibility: hidden; transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            pointer-events: none; line-height: 1.6; 
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
            border: 2px solid var(--aurum-gold);
            z-index: 99999;
        }
        
        /* Flèche de la bulle (pointe vers la sidebar) */
        #aurum-greeting::after {
            content: '';
            position: absolute;
            right: -16px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 16px solid white;
            border-top: 12px solid transparent;
            border-bottom: 12px solid transparent;
        }
        
        /* Bordure dorée pour la flèche */
        #aurum-greeting::before {
            content: '';
            position: absolute;
            right: -18px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 18px solid var(--aurum-gold);
            border-top: 14px solid transparent;
            border-bottom: 14px solid transparent;
            z-index: -1;
        }
        
        #aurum-greeting.show { 
            opacity: 1; 
            visibility: visible;
            transform: translateY(-50%) translateX(0); 
        }
        
        /* Avatar Aurum dans la bulle */
        .greeting-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--aurum-gold) 0%, #d4a76a 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 12px;
            box-shadow: 0 4px 12px rgba(197, 160, 89, 0.3);
        }
        
        .greeting-title {
            font-weight: 700;
            font-size: 16px;
            color: var(--aurum-navy);
            margin-bottom: 10px;
        }
        
        .greeting-text {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.6;
            position: relative;
        }
        
        /* Curseur clignotant pendant l'écriture */
        .greeting-text.typing::after {
            content: '|';
            color: var(--aurum-gold);
            font-weight: bold;
            animation: blink 0.8s infinite;
            margin-left: 2px;
        }
        
        @keyframes blink {
            0%, 49% { opacity: 1; }
            50%, 100% { opacity: 0; }
        }

        .side-nav-content { 
            width: 100%; opacity:0; transition:0.3s; display:flex; 
            flex-direction:column; padding: 10px 0; 
        }
        #side-nav-bar:hover .side-nav-content, #side-nav-bar.is-open .side-nav-content { opacity:1; }

        .side-nav-item { 
            display:flex; align-items:center; padding:15px 20px; color: var(--aurum-navy); 
            text-decoration:none; font-family:'Montserrat',sans-serif; font-size:12px; 
            font-weight:700; text-transform:uppercase; white-space:nowrap; 
            transition: 0.3s;
        }
        .side-nav-item:hover { background: rgba(197,160,89,0.1); color: var(--aurum-gold); }
        
        .side-nav-item span { margin-right: 12px; }
        
        /* Responsive sidebar */
        @media (max-width: 1024px) {
            #side-nav-bar { display: none; }
            
            #aurum-greeting {
                /* Sur mobile/tablette, la bulle apparaît en bas de l'écran */
                position: fixed;
                right: 10px;
                left: 10px;
                bottom: 80px; /* Au-dessus du bouton flottant mobile */
                top: auto;
                width: auto;
                max-width: 340px;
                margin: 0 auto;
                transform: none;
            }
            
            #aurum-greeting::after,
            #aurum-greeting::before {
                /* Masquer la flèche sur mobile */
                display: none;
            }
        }
        
        /* Bouton flottant mobile uniquement */
        #mobile-aurum-btn {
            display: none; /* Caché par défaut (desktop) */
        }
        
        @media (max-width: 1024px) {
            #mobile-aurum-btn {
                display: flex;
                position: fixed;
                bottom: 20px;
                right: 20px;
                width: 56px;
                height: 56px;
                background: linear-gradient(135deg, #C5A059 0%, #d4a76a 100%);
                border-radius: 50%;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                box-shadow: 0 8px 24px rgba(197, 160, 89, 0.4);
                cursor: pointer;
                z-index: 99997;
                transition: all 0.3s ease;
                border: 2px solid rgba(255, 255, 255, 0.3);
            }
            
            #mobile-aurum-btn:hover {
                transform: scale(1.1);
                box-shadow: 0 12px 32px rgba(197, 160, 89, 0.5);
            }
            
            #mobile-aurum-btn:active {
                transform: scale(0.95);
            }
            
            /* Animation d'apparition */
            #mobile-aurum-btn {
                animation: floatIn 0.6s ease-out;
            }
            
            @keyframes floatIn {
                from { 
                    transform: translateY(100px) scale(0);
                    opacity: 0;
                }
                to { 
                    transform: translateY(0) scale(1);
                    opacity: 1;
                }
            }
            
            /* Petit badge de notification (optionnel) */
            #mobile-aurum-btn::before {
                content: '';
                position: absolute;
                top: 8px;
                right: 8px;
                width: 12px;
                height: 12px;
                background: #4ade80;
                border-radius: 50%;
                border: 2px solid white;
                animation: pulse 2s infinite;
            }
        }
        
        @media (max-width: 480px) {
            #mobile-aurum-btn {
                width: 52px;
                height: 52px;
                bottom: 15px;
                right: 15px;
                font-size: 22px;
            }
        }
        
        /* Menu contextuel mobile */
        #mobile-aurum-menu {
            display: none;
            position: fixed;
            bottom: 85px;
            right: 20px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
            padding: 8px;
            z-index: 99998;
            min-width: 200px;
            border: 1px solid #e5e7eb;
        }
        
        @media (max-width: 1024px) {
            #mobile-aurum-menu.open {
                display: block;
                animation: menuSlideUp 0.3s ease-out;
            }
            
            @keyframes menuSlideUp {
                from { 
                    transform: translateY(20px);
                    opacity: 0;
                }
                to { 
                    transform: translateY(0);
                    opacity: 1;
                }
            }
            
            #mobile-aurum-menu .menu-item {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 14px 16px;
                color: #1f2937;
                text-decoration: none;
                font-size: 14px;
                font-weight: 600;
                border-radius: 12px;
                transition: 0.2s;
                font-family: 'Montserrat', sans-serif;
            }
            
            #mobile-aurum-menu .menu-item:hover {
                background: #f9fafb;
                color: #C5A059;
            }
            
            #mobile-aurum-menu .menu-item span {
                font-size: 20px;
            }
        }
        
        @media (max-width: 480px) {
            #mobile-aurum-menu {
                right: 15px;
                bottom: 75px;
                min-width: 180px;
            }
        }
    `;
    document.head.appendChild(style);

    const nav = document.createElement('div');
    nav.id = 'side-nav-bar';
    nav.innerHTML = `
        <div id="aurum-greeting">
            <div class="greeting-avatar">🤖</div>
            <div class="greeting-title">Bonjour ! 👋</div>
            <div class="greeting-text">
                Je m'appelle <strong>Aurum</strong>, l'assistant virtuel d'Aurum Conseil.<br><br>
                Je suis là pour vous guider et vous conseiller en cas de besoin. N'hésitez pas à me poser vos questions !
            </div>
        </div>
        <div class="side-nav-content">
            <div class="side-nav-item" id="btn-aurum-trigger">
                <span>🤖</span> Aurum AI
            </div>
            <a href="simulateurs.html" class="side-nav-item">
                <span>📊</span> Simulateurs
            </a>
            <a href="contact.html" class="side-nav-item">
                <span>✉️</span> Contact
            </a>
        </div>`;
    document.body.appendChild(nav);

    // Création du bouton mobile flottant
    const mobileBtn = document.createElement('div');
    mobileBtn.id = 'mobile-aurum-btn';
    mobileBtn.innerHTML = '🤖';
    document.body.appendChild(mobileBtn);

    // Création du menu contextuel mobile
    const mobileMenu = document.createElement('div');
    mobileMenu.id = 'mobile-aurum-menu';
    mobileMenu.innerHTML = `
        <div class="menu-item" id="mobile-chat-trigger">
            <span>🤖</span> Chat avec Aurum
        </div>
        <a href="simulateurs.html" class="menu-item">
            <span>📊</span> Simulateurs
        </a>
        <a href="contact.html" class="menu-item">
            <span>✉️</span> Contact
        </a>
    `;
    document.body.appendChild(mobileMenu);

    // Gestion du bouton mobile
    mobileBtn.onclick = (e) => {
        e.stopPropagation();
        mobileMenu.classList.toggle('open');
    };

    // Fermer le menu si on clique ailleurs
    document.addEventListener('click', (e) => {
        if (!e.target.closest('#mobile-aurum-btn') && !e.target.closest('#mobile-aurum-menu')) {
            mobileMenu.classList.remove('open');
        }
    });

    // Ouvrir le chat depuis le menu mobile
    document.getElementById('mobile-chat-trigger').onclick = () => {
        mobileMenu.classList.remove('open');
        window.toggleAurumChat();
    };

    // Fonction de bienvenue automatique
    window.triggerAurumWelcome = () => {
        console.log('🎯 Déclenchement de la bulle Aurum...');
        
        setTimeout(() => {
            console.log('📍 Étape 1 : Ouverture de la sidebar');
            nav.classList.add('is-open'); 
            
            setTimeout(() => {
                const greeting = document.getElementById('aurum-greeting');
                console.log('📍 Étape 2 : Récupération de la bulle', greeting);
                
                if (greeting) {
                    // D'abord montrer la bulle
                    greeting.classList.add('show');
                    console.log('📍 Étape 3 : Bulle visible (classe show ajoutée)');
                    console.log('📍 Opacity:', window.getComputedStyle(greeting).opacity);
                    console.log('📍 Visibility:', window.getComputedStyle(greeting).visibility);
                    
                    // Attendre que la bulle soit visible, puis démarrer l'effet typing
                    setTimeout(() => {
                        console.log('📍 Étape 4 : Démarrage de l\'effet typing');
                        typeWriter(greeting);
                    }, 300);
                }
                
                // Fermer après 8 secondes (pour laisser le temps de lire)
                setTimeout(() => {
                    const greeting = document.getElementById('aurum-greeting');
                    console.log('📍 Fermeture de la bulle');
                    if (greeting) greeting.classList.remove('show');
                    setTimeout(() => nav.classList.remove('is-open'), 600);
                }, 8000);
            }, 600);
        }, 1000);
    };

    // Toggle manuel
    nav.onclick = (e) => { 
        if (e.target.closest('#btn-aurum-trigger')) {
            window.toggleAurumChat();
            return;
        }
        nav.classList.toggle('is-open'); 
    };
}

// Effet typing amélioré pour la bulle de dialogue
function typeWriter(element) {
    const textElement = element.querySelector('.greeting-text');
    if (!textElement) {
        console.error('Element .greeting-text non trouvé');
        return;
    }
    
    // Sauvegarder le HTML original (avec les balises strong et br)
    const originalHTML = textElement.innerHTML;
    
    // Extraire uniquement le texte visible (sans les balises HTML)
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = originalHTML;
    const text = tempDiv.textContent || tempDiv.innerText || '';
    
    // Vider le contenu et démarrer l'animation
    textElement.innerHTML = '';
    textElement.style.minHeight = '80px'; // Pour éviter le saut visuel
    textElement.classList.add('typing'); // Ajouter le curseur clignotant
    
    let i = 0;
    const speed = 40; // millisecondes par caractère
    
    function type() {
        if (i < text.length) {
            // Ajouter le caractère suivant
            const currentChar = text.charAt(i);
            
            // Si c'est un espace après un point, ajouter un délai plus long
            if (i > 0 && text.charAt(i-1) === '.' && currentChar === ' ') {
                textElement.textContent += currentChar;
                i++;
                setTimeout(type, speed * 8); // Pause plus longue après un point
            } else {
                textElement.textContent += currentChar;
                i++;
                setTimeout(type, speed);
            }
        } else {
            // Animation terminée
            textElement.classList.remove('typing'); // Retirer le curseur
            
            // Restaurer le HTML avec le formatage
            setTimeout(() => {
                textElement.innerHTML = originalHTML;
                textElement.style.minHeight = 'auto';
            }, 200);
        }
    }
    
    // Démarrer l'animation
    type();
}

/* ============================================================
   IA AURUM – VERSION AMÉLIORÉE AVEC CLAUDE API
   ============================================================ */

(function () {

    /* ===================== INIT ===================== */
    function initAurumAI() {

        /* ---------- STYLE ---------- */
        if (document.getElementById('aurum-style')) return;

        const style = document.createElement('style');
        style.id = 'aurum-style';
        style.textContent = `
        #aurum-chat {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 380px;
            height: 550px;
            background: white;
            border-radius: 20px;
            border: 2px solid #C5A059;
            box-shadow: 0 20px 60px rgba(0,0,0,.5);
            z-index: 999999;
            display: none;
            flex-direction: column;
            overflow: hidden;
            font-family: 'Montserrat', sans-serif;
            pointer-events: all;
        }
        #aurum-chat.open { 
            display: flex; 
            animation: chatAppear 0.4s ease-out;
        }
        
        @keyframes chatAppear {
            from { transform: translateY(20px) scale(0.95); opacity: 0; }
            to { transform: translateY(0) scale(1); opacity: 1; }
        }

        .chat-header {
            background: linear-gradient(135deg, #0B243E 0%, #1a3a5c 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .chat-header-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .chat-avatar {
            width: 40px;
            height: 40px;
            background: #C5A059;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        
        .chat-status {
            font-size: 11px;
            opacity: 0.8;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .status-dot {
            width: 8px;
            height: 8px;
            background: #4ade80;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .chat-body {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: linear-gradient(to bottom, #f9fafb 0%, #ffffff 100%);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .chat-body::-webkit-scrollbar {
            width: 6px;
        }
        
        .chat-body::-webkit-scrollbar-thumb {
            background: #C5A059;
            border-radius: 10px;
        }

        .chat-footer {
            padding: 20px;
            display: flex;
            gap: 8px;
            border-top: 1px solid #eee;
            background: white;
        }

        #aurum-input {
            flex: 1;
            padding: 12px 15px;
            border-radius: 25px;
            border: 2px solid #e5e7eb;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
            font-family: 'Montserrat', sans-serif;
        }
        
        #aurum-input:focus {
            border-color: #C5A059;
            box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.1);
        }

        #aurum-send {
            background: #C5A059;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 700;
            transition: 0.3s;
            font-size: 14px;
        }
        
        #aurum-send:hover {
            background: #0B243E;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(197, 160, 89, 0.3);
        }

        .msg {
            padding: 12px 16px;
            border-radius: 18px;
            font-size: 14px;
            max-width: 80%;
            line-height: 1.6;
            word-wrap: break-word;
            animation: msgAppear 0.3s ease-out;
        }
        
        @keyframes msgAppear {
            from { transform: translateY(10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .msg.bot {
            background: #f3f4f6;
            color: #1f2937;
            align-self: flex-start;
            border-bottom-left-radius: 4px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .msg.user {
            background: linear-gradient(135deg, #0B243E 0%, #1a3a5c 100%);
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 4px;
            box-shadow: 0 2px 8px rgba(11, 36, 62, 0.3);
        }

        .typing {
            font-style: italic;
            color: #999;
            font-size: 12px;
            padding: 8px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .typing-dots {
            display: flex;
            gap: 4px;
        }
        
        .typing-dots span {
            width: 6px;
            height: 6px;
            background: #C5A059;
            border-radius: 50%;
            animation: typingDot 1.4s infinite;
        }
        
        .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
        .typing-dots span:nth-child(3) { animation-delay: 0.4s; }
        
        @keyframes typingDot {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-10px); }
        }
        
        #aurum-close {
            cursor: pointer;
            font-size: 24px;
            transition: 0.3s;
            padding: 5px;
        }
        
        #aurum-close:hover {
            transform: rotate(90deg);
            color: #C5A059;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #aurum-chat {
                width: calc(100% - 20px);
                height: calc(100vh - 100px);
                bottom: 10px;
                right: 10px;
                border-radius: 15px;
            }
        }
        `;
        document.head.appendChild(style);

        /* ---------- HTML ---------- */
        const chat = document.createElement('div');
        chat.id = 'aurum-chat';
        chat.innerHTML = `
            <div class="chat-header">
                <div class="chat-header-info">
                    <div class="chat-avatar">🤖</div>
                    <div>
                        <strong style="font-size: 16px;">Aurum</strong>
                        <div class="chat-status">
                            <span class="status-dot"></span>
                            En ligne
                        </div>
                    </div>
                </div>
                <span id="aurum-close">✕</span>
            </div>

            <div class="chat-body" id="aurum-messages">
                <div class="msg bot">
                    Bonjour ! 👋<br><br>
                    Je suis <strong>Aurum</strong>, l'assistant virtuel d'Aurum Conseil.<br><br>
                    Je peux vous renseigner sur nos services, nos simulateurs, 
                    et vous aider dans vos démarches financières.<br><br>
                    Comment puis-je vous aider aujourd'hui ?
                </div>
            </div>

            <div id="aurum-typing-indicator"></div>

            <div class="chat-footer">
                <input id="aurum-input" type="text" placeholder="Posez votre question…" autocomplete="off">
                <button id="aurum-send">Envoyer</button>
            </div>
        `;
        document.body.appendChild(chat);

        /* ---------- EVENTS ---------- */
        window.toggleAurumChat = () => {
            chat.classList.toggle('open');
            if (chat.classList.contains('open')) {
                setTimeout(() => document.getElementById('aurum-input').focus(), 150);
            }
        };

        document.getElementById('aurum-close').onclick = toggleAurumChat;
        document.getElementById('aurum-send').onclick = processAurumMsg;
        document.getElementById('aurum-input').addEventListener('keydown', e => {
            if (e.key === 'Enter') processAurumMsg();
        });
    }

    /* ===================== MESSAGE avec CLAUDE API ===================== */
    async function processAurumMsg() {

        const input = document.getElementById('aurum-input');
        const box = document.getElementById('aurum-messages');
        const indicator = document.getElementById('aurum-typing-indicator');
        const text = input.value.trim();

        if (!text) return;

        // Message utilisateur
        box.innerHTML += `<div class="msg user">${escapeHtml(text)}</div>`;
        input.value = '';
        box.scrollTop = box.scrollHeight;

        // Indicateur de frappe
        indicator.innerHTML = `
            <div class="typing">
                Aurum réfléchit
                <div class="typing-dots">
                    <span></span><span></span><span></span>
                </div>
            </div>
        `;

        // Contexte système pour Claude
        const systemPrompt = `Tu es "Aurum", l'assistant virtuel expert du cabinet Aurum Conseil dirigé par Emmanuel Schwalm.

EXPERTISE DU CABINET:
- Prévoyance et protection sociale
- Coaching budgétaire personnalisé
- Accompagnement des frontaliers Suisse
- Audit patrimonial
- Assistance administrative

TON RÔLE:
- Répondre aux questions sur les services du cabinet
- Guider vers les simulateurs appropriés (immobilier, fiscalité, épargne)
- Expliquer les concepts financiers de manière pédagogique
- Orienter vers la prise de rendez-vous si nécessaire

STYLE DE COMMUNICATION:
- Professionnel mais chaleureux
- Pédagogique et accessible
- Utilise des emojis avec parcimonie
- Phrases courtes et claires
- Toujours proposer une action concrète

IMPORTANT:
- Tu NE donnes PAS de conseils financiers personnalisés (réservés au RDV)
- Tu NE traites PAS de sujets privés ou personnels sans lien avec le cabinet
- Tu rediriges vers Emmanuel Schwalm pour les questions complexes

Format tes réponses en HTML simple (utilise <br> pour les sauts de ligne, <strong> pour les emphases).`;

        try {
            const res = await fetch('aurum-chat-api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    system: systemPrompt,
                    message: text
                })
            });

            const data = await res.json();
            indicator.innerHTML = '';

            if (data.error) {
                throw new Error(data.error);
            }

            const reply = data.response || "Je n'ai pas pu traiter votre demande.";
            box.innerHTML += `<div class="msg bot">${reply}</div>`;

        } catch (err) {
            indicator.innerHTML = '';
            box.innerHTML += `
                <div class="msg bot">
                    ⚠️ Une erreur est survenue. Je vous invite à contacter directement 
                    <strong>Emmanuel Schwalm</strong> via notre 
                    <a href="contact.html" style="color: #C5A059; font-weight: bold;">page contact</a>.
                </div>
            `;
            console.error('Erreur Aurum:', err);
        }

        box.scrollTop = box.scrollHeight;
    }

    // Fonction utilitaire pour échapper le HTML
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }

    /* ===================== LANCEMENT ===================== */
    document.readyState !== 'loading'
        ? initAurumAI()
        : document.addEventListener('DOMContentLoaded', initAurumAI);

})();