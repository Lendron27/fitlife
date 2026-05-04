<?php
session_start();
require_once __DIR__ . '/config.php';

// Invia risposta JSON ed esce
function jsonResponse($success, $data = null, $message = '', $httpCode = 200) {
    http_response_code($httpCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'data'    => $data,
        'message' => $message
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Verifica che l'utente sia loggato, altrimenti errore 401
function requireAuth() {
    if (!isset($_SESSION['utente_id'])) {
        jsonResponse(false, null, 'Autenticazione richiesta', 401);
    }
}

// Verifica ruolo admin
function requireAdmin() {
    requireAuth();
    if ($_SESSION['ruolo'] !== 'admin') {
        jsonResponse(false, null, 'Permessi insufficienti', 403);
    }
}

// Legge il body JSON della richiesta
function getJsonInput() {
    $raw = file_get_contents('php://input');
    return json_decode($raw, true) ?? [];
}

// Calcola posti disponibili (identica a prima)
function postiDisponibili($pdo, $corso_id) {
    $stmt = $pdo->prepare("SELECT posti_max FROM corsi WHERE id = ?");
    $stmt->execute([$corso_id]);
    $corso = $stmt->fetch();
    if (!$corso) return 0;
    $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM prenotazioni WHERE corso_id = ?");
    $stmt2->execute([$corso_id]);
    $occupati = $stmt2->fetchColumn();
    return $corso['posti_max'] - $occupati;
}
?>