<?php
session_start();
require_once 'config.php';

function isLoggedIn() {
    return isset($_SESSION['utente_id']);
}

function isAdmin() {
    return isset($_SESSION['ruolo']) && $_SESSION['ruolo'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Recupera posti disponibili per un corso (conta prenotazioni)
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