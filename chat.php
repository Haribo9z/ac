<?php
/**
 * AURUM CHAT API - Backend pour Claude AI
 * Gère les requêtes vers l'API Anthropic Claude
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Gérer les requêtes OPTIONS (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Vérifier que c'est bien une requête POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit();
}

// Récupérer les données
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['message']) || empty(trim($input['message']))) {
    http_response_code(400);
    echo json_encode(['error' => 'Message vide']);
    exit();
}

$userMessage = trim($input['message']);
$systemPrompt = $input['system'] ?? '';

// IMPORTANT: Remplacez par votre vraie clé API Claude
$CLAUDE_API_KEY = 'votre_cle_api_claude_ici';

// Si vous n'avez pas encore de clé API Claude, vous pouvez utiliser l'API Gemini en attendant
// Décommentez la section Gemini ci-dessous

/* ============================================================
   OPTION 1 : CLAUDE API (Recommandé)
   ============================================================ */

try {
    $ch = curl_init('https://api.anthropic.com/v1/messages');
    
    $payload = [
        'model' => 'claude-3-5-sonnet-20241022',
        'max_tokens' => 1024,
        'system' => $systemPrompt,
        'messages' => [
            [
                'role' => 'user',
                'content' => $userMessage
            ]
        ]
    ];
    
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'x-api-key: ' . $CLAUDE_API_KEY,
            'anthropic-version: 2023-06-01'
        ]
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        throw new Exception('Erreur API Claude: ' . $httpCode);
    }
    
    $data = json_decode($response, true);
    
    if (isset($data['content'][0]['text'])) {
        echo json_encode([
            'success' => true,
            'response' => $data['content'][0]['text']
        ]);
    } else {
        throw new Exception('Réponse API invalide');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Erreur serveur',
        'details' => $e->getMessage()
    ]);
}

/* ============================================================
   OPTION 2 : GEMINI API (Fallback si pas de clé Claude)
   ============================================================
   Décommentez cette section si vous utilisez Gemini
   ============================================================

$GEMINI_API_KEY = 'AIzaSyBUNe9tlRNj25hSR-JIYXzWKCM9bqqaInA';

try {
    $ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=' . $GEMINI_API_KEY);
    
    $payload = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $systemPrompt . "\n\nUtilisateur: " . $userMessage]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.7,
            'maxOutputTokens' => 1024
        ]
    ];
    
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json']
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        throw new Exception('Erreur API Gemini');
    }
    
    $data = json_decode($response, true);
    $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
    
    if (empty($reply)) {
        throw new Exception('Réponse vide');
    }
    
    echo json_encode([
        'success' => true,
        'response' => nl2br($reply)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Erreur serveur',
        'details' => $e->getMessage()
    ]);
}

*/
?>