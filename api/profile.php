<?php
require_once 'functions.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, null, 'Metodo non consentito', 405);
}

// Dati utente
$user = [
    'nome' => $_SESSION['nome'],
    'cognome' => $_SESSION['cognome'],
    'email' => $_SESSION['email'],
    'ruolo' => $_SESSION['ruolo']
];

// Prenotazioni
$stmt = $pdo->prepare("
    SELECT p.id AS prenotazione_id, c.nome AS corso_nome, c.orario, c.descrizione
    FROM prenotazioni p
    JOIN corsi c ON p.corso_id = c.id
    WHERE p.utente_id = ?
    ORDER BY c.orario
");
$stmt->execute([$_SESSION['utente_id']]);
$prenotazioni = $stmt->fetchAll(PDO::FETCH_ASSOC);

$user['prenotazioni'] = $prenotazioni;
jsonResponse(true, $user);
?>